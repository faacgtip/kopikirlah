param(
    [Parameter(Mandatory = $true)]
    [string]$Task
)

$ErrorActionPreference = 'Stop'
$cacheRoot = 'D:\.sbt-cache'

$dirs = @(
    "$cacheRoot\coursier",
    "$cacheRoot\ivy2",
    "$cacheRoot\boot",
    "$cacheRoot\sbt",
    "$cacheRoot\tmp"
)
foreach ($d in $dirs) {
    if (-not (Test-Path $d)) {
        New-Item -ItemType Directory -Path $d -Force | Out-Null
    }
}

$env:COURSIER_CACHE = "$cacheRoot\coursier"
$env:SBT_OPTS = "-Xmx1024m -Duser.home=$cacheRoot -Dcoursier.cache=$cacheRoot\coursier -Dsbt.ivy.home=$cacheRoot\ivy2 -Dsbt.boot.directory=$cacheRoot\boot -Dsbt.global.base=$cacheRoot\sbt -Djava.io.tmpdir=$cacheRoot\tmp"

$sbtExe = 'C:\Program Files (x86)\sbt\bin\sbt.bat'
if (-not (Test-Path $sbtExe)) {
    $sbtExe = 'sbt'
}

Push-Location $PSScriptRoot
try {
    & $sbtExe -batch $Task
    if ($LASTEXITCODE -ne 0) {
        exit $LASTEXITCODE
    }
} finally {
    Pop-Location
}
