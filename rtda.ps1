.\tests\BatchFilesRegression\Common\setCommonVarsDebugAll.ps1
$Env:shiftDateMode="hardShift"
$Env:updateAccountFixtureMode="true"
if (-not $args[0]) {
    Write-Host "Please provide the test case paths as a parameter."
    exit 1
}
php $Env:codecept run $args[0] --steps
