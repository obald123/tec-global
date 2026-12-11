<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

function import_slug(string $value): string
{
    $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
    $slug = strtolower(trim((string) $ascii));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
    return trim($slug, '-') ?: 'item';
}

function import_document(string $path): DOMDocument
{
    if (!is_file($path)) {
        throw new RuntimeException('Legacy source file is missing: ' . basename($path));
    }

    $document = new DOMDocument();
    $document->loadHTML('<?xml encoding="UTF-8">' . file_get_contents($path), LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
    return $document;
}

function node_text(?DOMNode $node): string
{
    $text = trim(preg_replace('/\s+/u', ' ', $node?->textContent ?? '') ?? '');
    foreach (['â', 'Â', 'Î', 'Ã'] as $marker) {
        if (str_contains($text, $marker)) {
            $candidate = iconv('UTF-8', 'Windows-1252//IGNORE', $text);
            if ($candidate !== false && preg_match('//u', $candidate) === 1) {
                return $candidate;
            }
            break;
        }
    }

    return $text;
}

$pdo = db();
$productsDocument = import_document(dirname(__DIR__) . '/legacy/products.html');
$xpath = new DOMXPath($productsDocument);
$categoriesAdded = 0;
$productsAdded = 0;

$pdo->beginTransaction();
try {
    $sections = $xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' category-section ')]");
    foreach ($sections as $section) {
        if (!$section instanceof DOMElement) {
            continue;
        }

        $slug = preg_replace('/^cat-/', '', $section->getAttribute('id')) ?? '';
        $name = node_text($xpath->query(".//h2", $section)->item(0));
        $description = node_text($xpath->query(".//p", $section)->item(0));
        if ($slug === '' || $name === '') {
            continue;
        }

        $insertCategory = $pdo->prepare(
            'INSERT IGNORE INTO categories (name, slug, description, sort_order) VALUES (?, ?, ?, ?)'
        );
        $insertCategory->execute([$name, $slug, $description, $categoriesAdded]);
        $categoriesAdded += $insertCategory->rowCount();

        $categoryQuery = $pdo->prepare('SELECT id FROM categories WHERE slug = ?');
        $categoryQuery->execute([$slug]);
        $categoryId = (int) $categoryQuery->fetchColumn();

        $cards = $xpath->query(".//*[contains(concat(' ', normalize-space(@class), ' '), ' product-card ')]", $section);
        foreach ($cards as $card) {
            $name = node_text($xpath->query(".//h4", $card)->item(0));
            if ($name === '') {
                continue;
            }

            $brand = node_text($xpath->query(".//span[contains(concat(' ', normalize-space(@class), ' '), ' badge ')]", $card)->item(0));
            $description = node_text($xpath->query(".//p[contains(concat(' ', normalize-space(@class), ' '), ' text-xs ')]", $card)->item(0));
            $image = $xpath->query(".//img", $card)->item(0);
            $imagePath = $image instanceof DOMElement ? trim($image->getAttribute('src')) : '';
            $existing = $pdo->prepare('SELECT id, description FROM products WHERE category_id = ? AND name = ? AND image_path = ?');
            $existing->execute([$categoryId, $name, $imagePath]);
            $existingProduct = $existing->fetch();
            if ($existingProduct) {
                $legacyDescription = node_text($xpath->query(".//p[contains(concat(' ', normalize-space(@class), ' '), ' text-xs ')]", $card)->item(0));
                if ($existingProduct['description'] !== $legacyDescription) {
                    $repair = $pdo->prepare('UPDATE products SET description=? WHERE id=? AND description=?');
                    $repair->execute([$legacyDescription, $existingProduct['id'], $existingProduct['description']]);
                }
                continue;
            }

            $baseSlug = import_slug($name);
            $slug = $baseSlug;
            $suffix = 2;
            while (true) {
                $exists = $pdo->prepare('SELECT id FROM products WHERE slug = ?');
                $exists->execute([$slug]);
                if (!$exists->fetchColumn()) {
                    break;
                }
                $slug = $baseSlug . '-' . $suffix++;
            }

            $insertProduct = $pdo->prepare(
                'INSERT IGNORE INTO products (category_id, name, slug, brand, description, image_path, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $insertProduct->execute([$categoryId, $name, $slug, $brand, $description, $imagePath, $productsAdded]);
            $productsAdded += $insertProduct->rowCount();
        }
    }

    $homeDocument = import_document(dirname(__DIR__) . '/legacy/index.html');
    $homeXpath = new DOMXPath($homeDocument);
    $brands = $homeXpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' partner-tile ')]//img");
    $brandOrder = 0;
    foreach ($brands as $image) {
        if (!$image instanceof DOMElement) {
            continue;
        }

        $name = trim($image->getAttribute('alt'));
        if ($name === '') {
            continue;
        }

        $brandInsert = $pdo->prepare(
            'INSERT IGNORE INTO brands (name, slug, logo_path, sort_order) VALUES (?, ?, ?, ?)'
        );
        $brandInsert->execute([
            $name,
            import_slug($name),
            trim($image->getAttribute('src')),
            $brandOrder++,
        ]);
    }

    $defaultContent = [
        'company_name' => 'Tec-Global Ltd',
        'phone' => '+250 788 618 335',
        'email' => 'info@tec-global.rw',
        'address' => 'KG 15 AVE, Isano Building, Kigali, Rwanda',
        'hero_label' => 'Electrical Automation — Est. 2019, Kigali Rwanda',
        'hero_title' => 'Powering Rwanda’s Industrial Future',
        'hero_subtitle' => 'Electrical automation solutions for Rwanda and East Africa — supply, installation, maintenance and upgrades.',
    ];
    $contentInsert = $pdo->prepare('INSERT IGNORE INTO site_content (content_key, content_value) VALUES (?, ?)');
    foreach ($defaultContent as $key => $value) {
        $contentInsert->execute([$key, $value]);
    }

    $pdo->commit();
} catch (Throwable $error) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    throw $error;
}

printf("Import complete: %d categories, %d products, featured brands checked.\n", $categoriesAdded, $productsAdded);
