$pyPaths = Get-ChildItem -Path "C:\Users\HP\AppData", "C:\Program Files", "C:\Program Files (x86)", "C:\" -Filter "python.exe" -Recurse -Depth 4 -ErrorAction SilentlyContinue | Select-Object -ExpandProperty FullName
Write-Host "FOUND_PYTHON:" ($pyPaths -join "; ")
