$app = New-Object -ComObject PowerPoint.Application
$pres = $app.Presentations.Add([Microsoft.Office.Core.MsoTriState]::msoFalse)
$slide = $pres.Slides.Add(1, 12)
Write-Host "Created test slide successfully. Total slides:" $pres.Slides.Count
$pres.Close()
$app.Quit()
