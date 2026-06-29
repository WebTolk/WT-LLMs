$ErrorActionPreference = 'Stop'

$root = Split-Path -Parent $PSScriptRoot
$packager = 'E:\.agents\tools\phing-packager\bin\packager.php'
$php = 'php'
$buildId = [System.Guid]::NewGuid().ToString('N').Substring(0, 8)
$outputDir = Join-Path $root ".packages\package-final-$buildId"
$packageZip = Join-Path $outputDir 'pkg_wtllms_0.1.27.zip'
$canonicalPackageZip = Join-Path $root '.packages\pkg_wtllms_0.1.27.zip'
$stageDir = Join-Path $root '.packages\.stage'

function Clear-PackagerStage {
    if (!(Test-Path -LiteralPath $stageDir)) {
        return
    }

    Get-ChildItem -LiteralPath $stageDir -Directory -Filter 'pkg_wtllms-0.1.27-*' |
        Remove-Item -Force -Recurse -ErrorAction SilentlyContinue
}

New-Item -ItemType Directory -Force -Path $outputDir | Out-Null

Push-Location $root
try {
    Clear-PackagerStage

    if (Test-Path -LiteralPath $packageZip) {
        Remove-Item -Force -LiteralPath $packageZip
    }

    & $php $packager package --config='.webtolk\build\package.config.json' --output-dir=$outputDir
    $exitCode = $LASTEXITCODE

    if ($exitCode -ne 0 -and !(Test-Path -LiteralPath $packageZip)) {
        throw "Package build failed: $packageZip"
    }

    if ($exitCode -ne 0) {
        Write-Warning "Packager returned $exitCode after creating $packageZip; continuing after cleanup."
    }

    Clear-PackagerStage
}
finally {
    Pop-Location
}

if (!(Test-Path -LiteralPath $packageZip)) {
    throw "Package was not created: $packageZip"
}

Copy-Item -Force -LiteralPath $packageZip -Destination $canonicalPackageZip -ErrorAction SilentlyContinue

Write-Host "Package created: $packageZip"
