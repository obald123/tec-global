    # Downloads all product images from tec-global.rw into product-images/
$out = "$PSScriptRoot\product-images"
New-Item -ItemType Directory -Force -Path $out | Out-Null

$images = @(
  # Low Voltage
  # APG-B2 and APG-C3 source URLs currently return 404, so the site uses local SVG fallback assets.
  @{ url="https://tec-global.rw/assets/img/products/LV%20Product/ES1500/1.jpg";                    file="lv-es1500.jpg" }
  @{ url="https://tec-global.rw/assets/img/products/LV%20Product/JBC-1%2035-70mm/1.jpg";           file="lv-jbc1.jpg" }
  @{ url="https://tec-global.rw/assets/img/products/LV%20Product/JBC-2%2035-150mm/1.jpg";          file="lv-jbc2.jpg" }
  # Fluke
  @{ url="https://tec-global.rw/assets/img/products/fluke/9040UK/1.jpg";                           file="fluke-9040uk.jpg" }
  @{ url="https://tec-global.rw/assets/img/products/fluke/F1664FC/1.jpg";                          file="fluke-f1664fc.jpg" }
  @{ url="https://tec-global.rw/assets/img/products/fluke/Fluke%201623-2%20GEO/1.webp";            file="fluke-1623-2-geo.webp" }
  @{ url="https://tec-global.rw/assets/img/products/fluke/Fluke%20323/1.jpg";                      file="fluke-323.jpg" }
  @{ url="https://tec-global.rw/assets/img/products/fluke/PROVA901/1.jpg";                         file="prova-901.jpg" }
  # Hototech
  @{ url="https://tec-global.rw/assets/img/products/hototech/FR2000/1.jpg";                        file="ht-fr2000.jpg" }
  @{ url="https://tec-global.rw/assets/img/products/hototech/HT113A/1.webp";                       file="ht-113a.webp" }
  @{ url="https://tec-global.rw/assets/img/products/hototech/HT113B/1.jpeg";                       file="ht-113b.jpeg" }
  # HT113C is already checked in; the known tec-global.rw URL currently returns 404.
  @{ url="https://tec-global.rw/assets/img/products/hototech/HT118A/1.jpg";                        file="ht-118a.jpg" }
  @{ url="https://tec-global.rw/assets/img/products/hototech/HT118C/1.jpg";                        file="ht-118c.jpg" }
  @{ url="https://tec-global.rw/assets/img/products/hototech/HT118D/1.webp";                       file="ht-118d.webp" }
  @{ url="https://tec-global.rw/assets/img/products/hototech/HT200A/1.webp";                       file="ht-200a.webp" }
  @{ url="https://tec-global.rw/assets/img/products/hototech/HT200D/1.webp";                       file="ht-200d.webp" }
  @{ url="https://tec-global.rw/assets/img/products/hototech/HT206A/1.webp";                       file="ht-206a.webp" }
  @{ url="https://tec-global.rw/assets/img/products/hototech/HT206B/1.webp";                       file="ht-206b.webp" }
  @{ url="https://tec-global.rw/assets/img/products/hototech/HT206D/1.webp";                       file="ht-206d.webp" }
  @{ url="https://tec-global.rw/assets/img/products/hototech/HT830L/1.jpg";                        file="ht-830l.jpg" }
  # Extech
  @{ url="https://tec-global.rw/assets/img/products/Extech/EX350/1.png";                           file="ex-350.png" }
  @{ url="https://tec-global.rw/assets/img/products/Extech/EX730/1.png";                           file="ex-730.png" }
  @{ url="https://tec-global.rw/assets/img/products/Extech/EX830/1.png";                           file="ex-830.png" }
  # MCCB/MCB Schneider
  @{ url="https://tec-global.rw/assets/img/products/Circuit%20Breaker/scheneider/A9R52491/1.PNG";   file="cb-a9r52491.png" }
  @{ url="https://tec-global.rw/assets/img/products/Circuit%20Breaker/scheneider/LV429640/1.PNG";   file="cb-lv429640.png" }
  @{ url="https://tec-global.rw/assets/img/products/Circuit%20Breaker/scheneider/LV430851/2.PNG";   file="cb-lv430851.png" }
  @{ url="https://tec-global.rw/assets/img/products/Circuit%20Breaker/scheneider/LV432694/1.PNG";   file="cb-lv432694.png" }
  @{ url="https://tec-global.rw/assets/img/products/Circuit%20Breaker/scheneider/LV432777/1.PNG";   file="cb-lv432777.png" }
  @{ url="https://tec-global.rw/assets/img/products/Circuit%20Breaker/scheneider/LV432877/1.PNG";   file="cb-lv432877.png" }
  @{ url="https://tec-global.rw/assets/img/products/Circuit%20Breaker/scheneider/LV525313/1.PNG";   file="cb-lv525313.png" }
  # MCCB/MCB Siemens
  @{ url="https://tec-global.rw/assets/img/products/Circuit%20Breaker/siemens/3va1450-4ef32/1.jpg"; file="cb-3va1450.jpg" }
  @{ url="https://tec-global.rw/assets/img/products/Circuit%20Breaker/siemens/3VL1710-1DD3/1.webp"; file="cb-3vl1710.webp" }
  @{ url="https://tec-global.rw/assets/img/products/Circuit%20Breaker/siemens/3VU1340-1MG00/1.jpg"; file="cb-3vu1340.jpg" }
  # Soft Starters
  @{ url="https://tec-global.rw/assets/img/products/Soft%20Starter/siemens/3RW3046-1BB14/1.png";   file="ss-3rw3046.png" }
  @{ url="https://tec-global.rw/assets/img/products/Soft%20Starter/siemens/3RW4026-1BB14/5.jpg";   file="ss-3rw4026.jpg" }
  @{ url="https://tec-global.rw/assets/img/products/Soft%20Starter/siemens/3RW4028-1BB14/1.jpg";   file="ss-3rw4028.jpg" }
  @{ url="https://tec-global.rw/assets/img/products/Soft%20Starter/siemens/3RW4036-1BB04/1.jpg";   file="ss-3rw4036.jpg" }
  # Variable Speed Drive
  @{ url="https://tec-global.rw/assets/img/products/Variabe%20Speed%20Drive/schneider/ATV320U15M2B/1.PNG"; file="vsd-atv320.png" }
  @{ url="https://tec-global.rw/assets/img/products/Variabe%20Speed%20Drive/schneider/ATV340U55N4/1.jpg";  file="vsd-atv340.jpg" }
  @{ url="https://tec-global.rw/assets/img/products/Variabe%20Speed%20Drive/schneider/ATV630D45N4/1.PNG";  file="vsd-atv630-45.png" }
  @{ url="https://tec-global.rw/assets/img/products/Variabe%20Speed%20Drive/schneider/ATV630U75N4/1.PNG";  file="vsd-atv630-75.png" }
)

$headers = @{ "Referer" = "https://tec-global.rw/"; "User-Agent" = "Mozilla/5.0" }
$ok = 0; $fail = 0

foreach ($img in $images) {
  $dest = Join-Path $out $img.file
  try {
    Invoke-WebRequest -Uri $img.url -OutFile $dest -Headers $headers -TimeoutSec 30 -ErrorAction Stop
    Write-Host "OK  $($img.file)" -ForegroundColor Green
    $ok++
  } catch {
    Write-Host "FAIL $($img.file) - $($_.Exception.Message)" -ForegroundColor Red
    $fail++
  }
}

Write-Host "Done: $ok downloaded, $fail failed." -ForegroundColor Cyan
