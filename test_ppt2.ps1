$app = New-Object -ComObject PowerPoint.Application
$app.DisplayAlerts = 1 # ppAlertsNone
$pres = $app.Presentations.Add([Microsoft.Office.Core.MsoTriState]::msoTrue)
$slide = $pres.Slides.Add(1, 12) # 12 = ppLayoutBlank
$shape = $slide.Shapes.AddShape(1, 100, 100, 400, 200) # 1 = msoShapeRectangle
$shape.TextFrame.TextRange.Text = "Hello PowerPoint 2021!"
$outPath = "c:\xampp\htdocs\Code\Server\Server\test_output.pptx"
$pres.SaveAs($outPath)
$pres.Close()
$app.Quit()
Write-Host "Successfully saved native PPTX to $outPath"
