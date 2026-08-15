# Native PowerPoint Presentation Generator for Proactive Server Monitoring & Alerts
# Generated via Microsoft PowerPoint COM Engine for Shuvranshu Samal (2022MT70100)

$ErrorActionPreference = "Stop"

Write-Host "Initializing Microsoft PowerPoint COM Engine..."
$app = New-Object -ComObject PowerPoint.Application
$app.DisplayAlerts = 1 # ppAlertsNone

$pres = $app.Presentations.Add([Microsoft.Office.Core.MsoTriState]::msoTrue)

# 16:9 Widescreen Layout (960 x 540 points = 13.33 x 7.5 inches)
$pres.PageSetup.SlideWidth = 960
$pres.PageSetup.SlideHeight = 540

# Color Ole Integer Definitions (Red + Green*256 + Blue*65536)
$cDark = 2758415       # #0f172a
$cCard = 3873310       # #1e293b
$cBorder = 5587251     # #334155
$cPrimary = 16299320   # #38bdf8
$cSecondary = 16288897 # #818cf8
$cSuccess = 10085172   # #34d399
$cWarning = 2408443    # #fbbf24
$cDanger = 7434744     # #f87171
$cWhite = 16777215     # #ffffff
$cMuted = 12099988     # #94a3b8
$cLight = 14800331     # #cbd5e1

function Add-Header {
    param($slide, $category, $title)
    
    # Slide Background
    $bg = $slide.Background
    $bg.Fill.Solid()
    $bg.Fill.ForeColor.RGB = $cDark
    
    # Category Tag
    $tbCat = $slide.Shapes.AddTextbox(1, 50, 20, 600, 20)
    $tbCat.TextFrame.TextRange.Text = $category.ToUpper()
    $tbCat.TextFrame.TextRange.Font.Name = 'Arial'
    $tbCat.TextFrame.TextRange.Font.Size = 10
    $tbCat.TextFrame.TextRange.Font.Bold = [Microsoft.Office.Core.MsoTriState]::msoTrue
    $tbCat.TextFrame.TextRange.Font.Color.RGB = $cSecondary
    $tbCat.TextFrame.MarginLeft = 0; $tbCat.TextFrame.MarginTop = 0
    
    # Main Title
    $tbTitle = $slide.Shapes.AddTextbox(1, 50, 42, 860, 40)
    $tbTitle.TextFrame.TextRange.Text = $title
    $tbTitle.TextFrame.TextRange.Font.Name = 'Arial'
    $tbTitle.TextFrame.TextRange.Font.Size = 22
    $tbTitle.TextFrame.TextRange.Font.Bold = [Microsoft.Office.Core.MsoTriState]::msoTrue
    $tbTitle.TextFrame.TextRange.Font.Color.RGB = $cPrimary
    $tbTitle.TextFrame.MarginLeft = 0; $tbTitle.TextFrame.MarginTop = 0
    
    # Separator Line
    $line = $slide.Shapes.AddShape(1, 50, 88, 860, 2)
    $line.Fill.Solid()
    $line.Fill.ForeColor.RGB = $cBorder
    $line.Line.Visible = [Microsoft.Office.Core.MsoTriState]::msoFalse
    
    # Footer
    $tbFoot = $slide.Shapes.AddTextbox(1, 50, 510, 860, 20)
    $tbFoot.TextFrame.TextRange.Text = 'BITS Pilani WILP | Shuvranshu Samal (2022MT70100) | LTM Bhubaneswar'
    $tbFoot.TextFrame.TextRange.Font.Name = 'Arial'
    $tbFoot.TextFrame.TextRange.Font.Size = 9
    $tbFoot.TextFrame.TextRange.Font.Color.RGB = $cMuted
    $tbFoot.TextFrame.TextRange.ParagraphFormat.Alignment = 2 # Center
    $tbFoot.TextFrame.MarginLeft = 0; $tbFoot.TextFrame.MarginTop = 0
}

function Add-Notes {
    param($slide, $text)
    try {
        $slide.NotesPage.Shapes.Placeholders.Item(2).TextFrame.TextRange.Text = $text
    } catch {
        # Suppress notes placeholder errors
    }
}

# ==========================================
# SLIDE 1: TITLE SLIDE
# ==========================================
$s1 = $pres.Slides.Add(1, 12)
Add-Header $s1 'BITS PILANI WILP VIVA PRESENTATION' 'Proactive Server Monitoring and Alerts'
Add-Notes $s1 'Good morning respected members of the evaluation panel, faculty mentor, supervisor Mr. Sunil Kumar Seth, and additional examiner Mr. Bishnu Narayan Panigrahi. I am Shuvranshu Samal (ID: 2022MT70100), presenting my MTech Software Engineering dissertation titled Proactive Server Monitoring and Alerts, carried out at LTM Bhubaneswar.'

# Badge Pill
$b1 = $s1.Shapes.AddShape(1, 230, 110, 500, 30)
$b1.Fill.Solid(); $b1.Fill.ForeColor.RGB = $cCard
$b1.Line.Color.RGB = $cPrimary; $b1.Line.Weight = 1.5
$b1.TextFrame.TextRange.Text = 'MTech Software Engineering Dissertation (SEMTZG628T)'
$b1.TextFrame.TextRange.Font.Name = 'Arial'
$b1.TextFrame.TextRange.Font.Size = 11
$b1.TextFrame.TextRange.Font.Bold = [Microsoft.Office.Core.MsoTriState]::msoTrue
$b1.TextFrame.TextRange.Font.Color.RGB = $cPrimary
$b1.TextFrame.TextRange.ParagraphFormat.Alignment = 2

# Main Subtitle Text
$tb1Sub = $s1.Shapes.AddTextbox(1, 50, 155, 860, 45)
$tb1Sub.TextFrame.TextRange.Text = 'A Scalable, Real-Time Health and Anomaly Detection System built with Open-Source Technologies'
$tb1Sub.TextFrame.TextRange.Font.Name = 'Arial'
$tb1Sub.TextFrame.TextRange.Font.Size = 15
$tb1Sub.TextFrame.TextRange.Font.Color.RGB = $cMuted
$tb1Sub.TextFrame.TextRange.ParagraphFormat.Alignment = 2

# 3 Info Cards
$cardsData1 = @(
    @{ Left=50;  Title='STUDENT DETAILS'; Text="Shuvranshu Samal`nID: 2022MT70100`nBITS Pilani (WILP Division)" },
    @{ Left=345; Title='SUPERVISOR AND EXAMINER'; Text="Sunil Kumar Seth (Dev Lead)`nBishnu Nr. Panigrahi (Senior SE)`nLTM Bhubaneswar" },
    @{ Left=640; Title='DISSERTATION METADATA'; Text="Course: SEMTZG628T`nDuration: 4 Months`nSubmission: July 2026" }
)

foreach ($cd in $cardsData1) {
    $card = $s1.Shapes.AddShape(1, $cd.Left, 220, 270, 260)
    $card.Fill.Solid(); $card.Fill.ForeColor.RGB = $cCard
    $card.Line.Color.RGB = $cBorder; $card.Line.Weight = 1
    
    $tbC = $s1.Shapes.AddTextbox(1, ($cd.Left + 15), 235, 240, 230)
    $tbC.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
    
    $p1 = $tbC.TextFrame.TextRange.Paragraphs(1)
    $p1.Text = $cd.Title + "`n`n"
    $p1.Font.Name = 'Arial'; $p1.Font.Size = 11; $p1.Font.Bold = [Microsoft.Office.Core.MsoTriState]::msoTrue; $p1.Font.Color.RGB = $cPrimary
    
    $p2 = $tbC.TextFrame.TextRange.Paragraphs(2)
    $p2.Text = $cd.Text
    $p2.Font.Name = 'Arial'; $p2.Font.Size = 12; $p2.Font.Color.RGB = $cWhite
}

# ==========================================
# SLIDE 2: INTRODUCTION & MOTIVATION
# ==========================================
$s2 = $pres.Slides.Add(2, 12)
Add-Header $s2 'INTRODUCTION AND MOTIVATION' 'Background and Significance'
Add-Notes $s2 'Servers are the backbone of modern enterprise infrastructure. However, traditional server management often acts reactively. The primary motivation of this dissertation is to build a lightweight, open-source proactive monitoring system.'

$c2L = $s2.Shapes.AddShape(1, 50, 110, 415, 380)
$c2L.Fill.Solid(); $c2L.Fill.ForeColor.RGB = $cCard; $c2L.Line.Color.RGB = $cPrimary; $c2L.Line.Weight = 1.5
$tb2L = $s2.Shapes.AddTextbox(1, 70, 130, 375, 340)
$tb2L.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
$tb2L.TextFrame.TextRange.Text = "THE IT INFRASTRUCTURE CHALLENGE`n`n- Enterprise systems heavily rely on 24/7 server availability.`n`n- Cost of Downtime: Modern businesses suffer thousands of dollars per minute of unplanned outage.`n`n- Resource Bottlenecks: Undetected memory leaks and CPU spikes severely degrade server responsiveness."
$tb2L.TextFrame.TextRange.Font.Name = 'Arial'; $tb2L.TextFrame.TextRange.Font.Size = 13; $tb2L.TextFrame.TextRange.Font.Color.RGB = $cLight

$c2R = $s2.Shapes.AddShape(1, 495, 110, 415, 380)
$c2R.Fill.Solid(); $c2R.Fill.ForeColor.RGB = $cCard; $c2R.Line.Color.RGB = $cSuccess; $c2R.Line.Weight = 1.5
$tb2R = $s2.Shapes.AddTextbox(1, 515, 130, 375, 340)
$tb2R.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
$tb2R.TextFrame.TextRange.Text = "MOTIVATION FOR PROACTIVE SOLUTION`n`n- Shift from reactive firefighting to proactive intervention (preventing crashes).`n`n- Continuous Telemetry: Real-time tracking of CPU, RAM, Disk space, and Network throughput.`n`n- Instant Alerts: Automated threshold alerts via Email and Dashboard at zero licensing cost."
$tb2R.TextFrame.TextRange.Font.Name = 'Arial'; $tb2R.TextFrame.TextRange.Font.Size = 13; $tb2R.TextFrame.TextRange.Font.Color.RGB = $cLight

# ==========================================
# SLIDE 3: PROBLEM STATEMENT
# ==========================================
$s3 = $pres.Slides.Add(3, 12)
Add-Header $s3 'PROBLEM STATEMENT' 'Limitations of Existing Solutions'
Add-Notes $s3 'In our analysis of existing monitoring methods, we identified three major gaps: manual monitoring is error-prone, periodic scripts miss real-time anomalies, and commercial solutions are too complex and expensive.'

$cards3 = @(
    @{ Left=50;  Title='Manual Monitoring'; Text="Relying on human admins to inspect server logs.`n`n- Time-consuming and tedious`n- High human error risk`n- Delayed issue detection" },
    @{ Left=345; Title='Periodic Scripts'; Text="Running scheduled cron scripts at fixed intervals.`n`n- Misses transient CPU spikes`n- No instant alert pipeline`n- Gaps between cycles" },
    @{ Left=640; Title='Commercial Tools'; Text="Enterprise tools like Nagios, Zabbix, SolarWinds.`n`n- Extremely costly licenses`n- Complex configuration`n- Heavy resource usage" }
)

foreach ($cd in $cards3) {
    $card = $s3.Shapes.AddShape(1, $cd.Left, 110, 270, 270)
    $card.Fill.Solid(); $card.Fill.ForeColor.RGB = $cCard; $card.Line.Color.RGB = $cWarning; $card.Line.Weight = 1.5
    
    $tbC = $s3.Shapes.AddTextbox(1, ($cd.Left + 15), 125, 240, 240)
    $tbC.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
    $tbC.TextFrame.TextRange.Text = $cd.Title.ToUpper() + "`n`n" + $cd.Text
    $tbC.TextFrame.TextRange.Font.Name = 'Arial'; $tbC.TextFrame.TextRange.Font.Size = 12; $tbC.TextFrame.TextRange.Font.Color.RGB = $cLight
}

$c3B = $s3.Shapes.AddShape(1, 50, 400, 860, 90)
$c3B.Fill.Solid(); $c3B.Fill.ForeColor.RGB = $cCard; $c3B.Line.Color.RGB = $cPrimary; $c3B.Line.Weight = 1.5
$tb3B = $s3.Shapes.AddTextbox(1, 70, 410, 820, 70)
$tb3B.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
$tb3B.TextFrame.TextRange.Text = "CORE PROBLEM ADDRESSED:`nNeed for an agile, lightweight, open-source web application combining real-time metric tracking, customizable thresholds, zero license costs, and instant multi-channel alerting."
$tb3B.TextFrame.TextRange.Font.Name = 'Arial'; $tb3B.TextFrame.TextRange.Font.Size = 13; $tb3B.TextFrame.TextRange.Font.Color.RGB = $cWhite

# ==========================================
# SLIDE 4: PROJECT OBJECTIVES
# ==========================================
$s4 = $pres.Slides.Add(4, 12)
Add-Header $s4 'PROJECT OBJECTIVES' 'Primary Goals and System Scope'
Add-Notes $s4 'The primary objectives of this project are continuous telemetry, instant multi-channel alerting, proactive health insights, comprehensive reporting, and role-based access control.'

$c4L = $s4.Shapes.AddShape(1, 50, 110, 415, 380)
$c4L.Fill.Solid(); $c4L.Fill.ForeColor.RGB = $cCard; $c4L.Line.Color.RGB = $cPrimary; $c4L.Line.Weight = 1.5
$tb4L = $s4.Shapes.AddTextbox(1, 70, 130, 375, 340)
$tb4L.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
$tb4L.TextFrame.TextRange.Text = "KEY PROJECT OBJECTIVES`n`n1. Continuous Monitoring: Real-time tracking of CPU, RAM, Disk, and Network.`n`n2. Instant Alert Engine: Multi-channel triggers (Dashboard, Email, SMS) on threshold breach.`n`n3. Reporting and Analytics: Historical trends, peak usage analysis, PDF/Excel export.`n`n4. Role-Based Access (RBAC): Multi-tier permissions (Admin, Manager, Read-Only)."
$tb4L.TextFrame.TextRange.Font.Name = 'Arial'; $tb4L.TextFrame.TextRange.Font.Size = 12; $tb4L.TextFrame.TextRange.Font.Color.RGB = $cLight

$c4R = $s4.Shapes.AddShape(1, 495, 110, 415, 380)
$c4R.Fill.Solid(); $c4R.Fill.ForeColor.RGB = $cCard; $c4R.Line.Color.RGB = $cSuccess; $c4R.Line.Weight = 1.5
$tb4R = $s4.Shapes.AddTextbox(1, 515, 130, 375, 340)
$tb4R.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
$tb4R.TextFrame.TextRange.Text = "SYSTEM SCOPE AND ENVIRONMENT`n`n- Target Environment: Small-to-Medium Enterprises (SMEs) and modular server clusters.`n`n- Technology Stack: PHP 8.2, MySQL, JavaScript, HTML5/CSS3, XAMPP / Apache, Bootstrap.`n`n- Performance Target: Sub-2 second metric response time without system degradation."
$tb4R.TextFrame.TextRange.Font.Name = 'Arial'; $tb4R.TextFrame.TextRange.Font.Size = 12; $tb4R.TextFrame.TextRange.Font.Color.RGB = $cLight

# ==========================================
# SLIDE 5: LITERATURE SURVEY
# ==========================================
$s5 = $pres.Slides.Add(5, 12)
Add-Header $s5 'LITERATURE SURVEY' 'Comparative Research Matrix'
Add-Notes $s5 'Our literature survey reviewed recent work in IoT and server monitoring. Specifically, Luis et al. (2025) and Shukla (2023) established that real-time streaming of CPU, memory, and network metrics significantly reduces system downtime.'

$tShape5 = $s5.Shapes.AddTable(5, 5, 50, 115, 860, 370)
$table5 = $tShape5.Table
$colWidths5 = @(130, 170, 200, 180, 180)
for ($i = 0; $i -lt 5; $i++) { $table5.Columns.Item($i+1).Width = $colWidths5[$i] }

$headers5 = @('Author(s) and Year', 'Research Title', 'Methodology', 'Key Findings', 'Relevance to Project')
$rows5 = @(
    @('Islam et al. (2023)', 'Deep Learning IoT System', 'IoT Sensors -> CNN + Attention', 'Real-time health anomaly alerts', 'Cloud alert processing model'),
    @('Ahila et al. (2023)', 'AI IoMT Architecture', 'IoMT -> Hybrid ResNet ML', 'High classification accuracy', 'Multi-tier metric ingestion'),
    @('Shukla, S. (2023)', 'Real-Time Data Streaming', 'Data Streaming -> Analytics', 'Early issue detection via streaming', 'Low-latency telemetry streaming'),
    @('Luis et al. (2025)', 'Intelligent Server Monitoring', 'CPU/RAM Telemetry -> ML', 'Minimizes server downtime', 'Closest Benchmark for project')
)

for ($c = 1; $c -le 5; $c++) {
    $cell = $table5.Cell(1, $c)
    $cell.Shape.Fill.Solid(); $cell.Shape.Fill.ForeColor.RGB = $cCard
    $cell.Shape.TextFrame.TextRange.Text = $headers5[$c-1]
    $cell.Shape.TextFrame.TextRange.Font.Name = 'Arial'; $cell.Shape.TextFrame.TextRange.Font.Size = 10; $cell.Shape.TextFrame.TextRange.Font.Bold = [Microsoft.Office.Core.MsoTriState]::msoTrue; $cell.Shape.TextFrame.TextRange.Font.Color.RGB = $cPrimary
}

for ($r = 1; $r -le 4; $r++) {
    for ($c = 1; $c -le 5; $c++) {
        $cell = $table5.Cell(($r+1), $c)
        $cell.Shape.Fill.Solid(); $cell.Shape.Fill.ForeColor.RGB = $cDark
        $cell.Shape.TextFrame.TextRange.Text = $rows5[$r-1][$c-1]
        $cell.Shape.TextFrame.TextRange.Font.Name = 'Arial'; $cell.Shape.TextFrame.TextRange.Font.Size = 9.5; $cell.Shape.TextFrame.TextRange.Font.Color.RGB = $cLight
    }
}

# ==========================================
# SLIDE 6: SRS REQUIREMENTS
# ==========================================
$s6 = $pres.Slides.Add(6, 12)
Add-Header $s6 'SOFTWARE REQUIREMENTS SPECIFICATION' 'Functional and Non-Functional Requirements'
Add-Notes $s6 'The SRS defines both functional requirements—such as live metric polling, alert threshold evaluation, and report exports—and non-functional requirements including sub-2 second UI response times, 99.9% availability, and strict role-based access control.'

$c6L = $s6.Shapes.AddShape(1, 50, 110, 415, 380)
$c6L.Fill.Solid(); $c6L.Fill.ForeColor.RGB = $cCard; $c6L.Line.Color.RGB = $cPrimary; $c6L.Line.Weight = 1.5
$tb6L = $s6.Shapes.AddTextbox(1, 70, 125, 375, 350)
$tb6L.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
$tb6L.TextFrame.TextRange.Text = "FUNCTIONAL REQUIREMENTS (FR1 - FR6)`n`n- FR1 Real-Time Telemetry: Live metrics collection (CPU %, RAM MB, Disk GB, Network KB/s).`n`n- FR2 Alert Engine: Configurable warning (75%) and critical (90%) thresholds with email/SMS.`n`n- FR3 Interactive Dashboard: Live visual charts (Chart.js), uptime gauges, status cards.`n`n- FR4 Analytics and Export: PDF/Text performance reports for selected date ranges.`n`n- FR5 RBAC: Role permissions, password reset, OTP verification.`n`n- FR6 Backup and Audit: Automated DB snapshot management and audit logs."
$tb6L.TextFrame.TextRange.Font.Name = 'Arial'; $tb6L.TextFrame.TextRange.Font.Size = 11; $tb6L.TextFrame.TextRange.Font.Color.RGB = $cLight

$c6R = $s6.Shapes.AddShape(1, 495, 110, 415, 380)
$c6R.Fill.Solid(); $c6R.Fill.ForeColor.RGB = $cCard; $c6R.Line.Color.RGB = $cSuccess; $c6R.Line.Weight = 1.5
$tb6R = $s6.Shapes.AddTextbox(1, 515, 125, 375, 350)
$tb6R.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
$tb6R.TextFrame.TextRange.Text = "NON-FUNCTIONAL REQUIREMENTS (NFR1 - NFR5)`n`n- NFR1 Performance: < 2 seconds metric refresh response time under load.`n`n- NFR2 Availability: Target system uptime of 99.9% with auto-reconnection.`n`n- NFR3 Security: Bcrypt/SHA256 password encryption, session guards, SQLi protection.`n`n- NFR4 Usability: Responsive layout supporting Desktop, Tablet, Mobile (WCAG compliant).`n`n- NFR5 Maintainability: Modular PHP structure separating DB logic, auth, and UI."
$tb6R.TextFrame.TextRange.Font.Name = 'Arial'; $tb6R.TextFrame.TextRange.Font.Size = 11; $tb6R.TextFrame.TextRange.Font.Color.RGB = $cLight

# ==========================================
# SLIDE 7: FEASIBILITY ANALYSIS
# ==========================================
$s7 = $pres.Slides.Add(7, 12)
Add-Header $s7 'FEASIBILITY ANALYSIS' 'Technical, Economic and Operational Feasibility'
Add-Notes $s7 'Our feasibility study confirms all three pillars: Technically feasible using PHP/MySQL/JS stack; Economically viable due to zero licensing cost; and Operationally seamless with an intuitive UI requiring virtually zero administrator training.'

$cards7 = @(
    @{ Left=50;  Title='Technical Feasibility'; Text="Built using standard open-source technologies (PHP 8.2, MySQL, JavaScript, HTML5/CSS3).`n`n- Native OS metric collection`n- Asynchronous AJAX updates`n- Modular, scalable architecture`n- Easy cloud / local deployment" },
    @{ Left=345; Title='Economic Feasibility'; Text="Highly cost-effective solution with 100% open-source software stack.`n`n- Zero software licensing cost`n- No proprietary hardware needed`n- Low operational overhead`n- High ROI for SMEs" },
    @{ Left=640; Title='Operational Feasibility'; Text="Designed for seamless adoption by IT admins with minimal onboarding.`n`n- Intuitive web dashboard`n- Automated alert dispatches`n- Integrates with ERP/CRM`n- Smooth deployment flow" }
)

foreach ($cd in $cards7) {
    $card = $s7.Shapes.AddShape(1, $cd.Left, 110, 270, 380)
    $card.Fill.Solid(); $card.Fill.ForeColor.RGB = $cCard; $card.Line.Color.RGB = $cPrimary; $card.Line.Weight = 1.5
    
    $tbC = $s7.Shapes.AddTextbox(1, ($cd.Left + 15), 130, 240, 340)
    $tbC.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
    $tbC.TextFrame.TextRange.Text = $cd.Title.ToUpper() + "`n`n" + $cd.Text
    $tbC.TextFrame.TextRange.Font.Name = 'Arial'; $tbC.TextFrame.TextRange.Font.Size = 12; $tbC.TextFrame.TextRange.Font.Color.RGB = $cLight
}

# ==========================================
# SLIDE 8: SYSTEM ARCHITECTURE
# ==========================================
$s8 = $pres.Slides.Add(8, 12)
Add-Header $s8 'SYSTEM ARCHITECTURE' 'Multi-Tier System Architecture'
Add-Notes $s8 'The architecture follows a classic multi-tier paradigm. The front-end renders real-time data using HTML5/Bootstrap/Chart.js; the middle-tier PHP business logic processes metrics and evaluates alert rules; and the back-end MySQL database handles structured data persistence.'

$c8L = $s8.Shapes.AddShape(1, 50, 110, 415, 380)
$c8L.Fill.Solid(); $c8L.Fill.ForeColor.RGB = $cCard; $c8L.Line.Color.RGB = $cPrimary; $c8L.Line.Weight = 1.5
$tb8L = $s8.Shapes.AddTextbox(1, 70, 125, 375, 350)
$tb8L.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
$tb8L.TextFrame.TextRange.Text = "MULTI-TIER ARCHITECTURAL LAYERS`n`n1. Presentation Layer (Front-End):`nHTML5, CSS3, JavaScript, Bootstrap, Chart.js live charts, responsive UI.`n`n2. Business Logic Layer (PHP Backend):`nMetric parsing, threshold evaluator, SMTP mailer, RBAC, AI assistant logic.`n`n3. Data Layer (MySQL Database):`nStores user auth, real-time metric logs, alert history, and audit trails."
$tb8L.TextFrame.TextRange.Font.Name = 'Arial'; $tb8L.TextFrame.TextRange.Font.Size = 12; $tb8L.TextFrame.TextRange.Font.Color.RGB = $cLight

$c8R = $s8.Shapes.AddShape(1, 495, 110, 415, 380)
$c8R.Fill.Solid(); $c8R.Fill.ForeColor.RGB = $cCard; $c8R.Line.Color.RGB = $cSuccess; $c8R.Line.Weight = 1.5
$tb8R = $s8.Shapes.AddTextbox(1, 515, 125, 375, 350)
$tb8R.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
$tb8R.TextFrame.TextRange.Text = "CLOUD AND API INTEGRATIONS`n`n- Cloud Telemetry: Deployable on AWS EC2, GCP, or local XAMPP web servers.`n`n- External REST APIs: REST endpoints exposing metric data to Grafana and ERP tools (grafana.php).`n`n- SMTP Mailer and SMS: Asynchronous notification dispatcher (smtp_mailer.php).`n`n- Security Layer: Session guards, OTP verification (verify_otp.php), and RBAC filters."
$tb8R.TextFrame.TextRange.Font.Name = 'Arial'; $tb8R.TextFrame.TextRange.Font.Size = 12; $tb8R.TextFrame.TextRange.Font.Color.RGB = $cLight

# ==========================================
# SLIDE 9: DATA FLOW & PIPELINE
# ==========================================
$s9 = $pres.Slides.Add(9, 12)
Add-Header $s9 'SYSTEM DESIGN' 'Data Flow and Alerting Pipeline'
Add-Notes $s9 'This flow diagram illustrates the end-to-end telemetry lifecycle: telemetry agents collect server data, the backend validates values and compares them against warning/critical thresholds, triggering instant alert dispatches and updating the live dashboard.'

$cards9 = @(
    @{ Left=50;  Title='1. Collection'; Text="Agents track CPU, RAM, Disk and Network" },
    @{ Left=265; Title='2. Processing'; Text="Sanitizes and parses incoming telemetry" },
    @{ Left=480; Title='3. Threshold'; Text="Compares against warning/critical limits" },
    @{ Left=695; Title='4. Alerting'; Text="Dashboard banner push + Email/SMS" }
)

foreach ($cd in $cards9) {
    $card = $s9.Shapes.AddShape(1, $cd.Left, 110, 215, 110)
    $card.Fill.Solid(); $card.Fill.ForeColor.RGB = $cCard; $card.Line.Color.RGB = $cPrimary; $card.Line.Weight = 1.5
    
    $tbC = $s9.Shapes.AddTextbox(1, ($cd.Left + 10), 120, 195, 90)
    $tbC.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
    $tbC.TextFrame.TextRange.Text = $cd.Title.ToUpper() + "`n`n" + $cd.Text
    $tbC.TextFrame.TextRange.Font.Name = 'Arial'; $tbC.TextFrame.TextRange.Font.Size = 11; $tbC.TextFrame.TextRange.Font.Color.RGB = $cLight
}

$c9B = $s9.Shapes.AddShape(1, 50, 240, 860, 250)
$c9B.Fill.Solid(); $c9B.Fill.ForeColor.RGB = $cCard; $c9B.Line.Color.RGB = $cSuccess; $c9B.Line.Weight = 1.5

$tb9B = $s9.Shapes.AddTextbox(1, 70, 255, 820, 220)
$tb9B.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
$tb9B.TextFrame.TextRange.Text = "SEQUENCE OF SYSTEM OPERATIONS`n`n1. Initialization: Load config settings, establish MySQL connection, start metric collection timers.`n2. Metric Ingestion: Collect hardware metrics via system calls (cpu_load.php, memory_usage.php).`n3. Rule Evaluation: Check if CPU > 80% or RAM > 85%. If exceeded, generate alert log (check_alerts.php).`n4. Notification Dispatch: Send real-time SSE/AJAX alert push to UI dashboard and send SMTP email.`n5. Persistence and Audit: Log metrics to DB (db.php) for historical reporting and audit inspection."
$tb9B.TextFrame.TextRange.Font.Name = 'Arial'; $tb9B.TextFrame.TextRange.Font.Size = 12; $tb9B.TextFrame.TextRange.Font.Color.RGB = $cLight

# ==========================================
# SLIDE 10: CODEBASE & MODULES
# ==========================================
$s10 = $pres.Slides.Add(10, 12)
Add-Header $s10 'IMPLEMENTATION' 'Codebase and Key Modules Overview'
Add-Notes $s10 'The implemented codebase comprises over 50 structured files. Key files include dashboard.php for live telemetry, check_alerts.php for evaluating metric thresholds, ai_assistant.php for intelligent troubleshooting, and reports.php for exporting detailed server health analytics.'

$cards10 = @(
    @{ Left=50;  Title='Telemetry Modules'; Text="- dashboard.php - Main executive portal`n- cpu_load.php - CPU load tracker`n- memory_usage.php - RAM and swap tracker`n- disk_usage.php - Partition storage`n- network_info.php - Bandwidth stats" },
    @{ Left=345; Title='Alert and Security'; Text="- check_alerts.php - Threshold evaluator`n- real_time_alerts.php - SSE alert push`n- security_logs.php - Audit trails`n- verify_otp.php - 2FA authentication`n- backup_management.php - DB snapshots" },
    @{ Left=640; Title='Analytics and AI'; Text="- ai_assistant.php - AI troubleshooting`n- reports.php - PDF/Text report builder`n- grafana.php - Grafana bridge`n- uptime.php - High availability SLA`n- server_management.php - Node registry" }
)

foreach ($cd in $cards10) {
    $card = $s10.Shapes.AddShape(1, $cd.Left, 110, 270, 380)
    $card.Fill.Solid(); $card.Fill.ForeColor.RGB = $cCard; $card.Line.Color.RGB = $cPrimary; $card.Line.Weight = 1.5
    
    $tbC = $s10.Shapes.AddTextbox(1, ($cd.Left + 15), 130, 240, 340)
    $tbC.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
    $tbC.TextFrame.TextRange.Text = $cd.Title.ToUpper() + "`n`n" + $cd.Text
    $tbC.TextFrame.TextRange.Font.Name = 'Arial'; $tbC.TextFrame.TextRange.Font.Size = 12; $tbC.TextFrame.TextRange.Font.Color.RGB = $cLight
}

# ==========================================
# SLIDE 11: TESTING METHODOLOGY
# ==========================================
$s11 = $pres.Slides.Add(11, 12)
Add-Header $s11 'TESTING AND QA' 'Testing Strategies and Issue Resolution'
Add-Notes $s11 'Our rigorous QA process covered Unit, Integration, System, and UAT testing. During integration testing, we resolved a data synchronization lag by optimizing database query indexing, and fixed UI sluggishness during large report generation by implementing paginated AJAX calls.'

$c11L = $s11.Shapes.AddShape(1, 50, 110, 415, 380)
$c11L.Fill.Solid(); $c11L.Fill.ForeColor.RGB = $cCard; $c11L.Line.Color.RGB = $cPrimary; $c11L.Line.Weight = 1.5
$tb11L = $s11.Shapes.AddTextbox(1, 70, 125, 375, 350)
$tb11L.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
$tb11L.TextFrame.TextRange.Text = "TESTING STRATEGIES EMPLOYED`n`n- Unit Testing: Tested individual modules (cpu_load.php, functions.php) in isolation to verify data parsing.`n`n- Integration Testing: Verified data flow between telemetry collector, MySQL DB, and alert engine.`n`n- System Testing: Validated total system functionality against all SRS specifications.`n`n- User Acceptance Testing (UAT): Evaluated by system admins in simulated production."
$tb11L.TextFrame.TextRange.Font.Name = 'Arial'; $tb11L.TextFrame.TextRange.Font.Size = 11.5; $tb11L.TextFrame.TextRange.Font.Color.RGB = $cLight

$c11R = $s11.Shapes.AddShape(1, 495, 110, 415, 380)
$c11R.Fill.Solid(); $c11R.Fill.ForeColor.RGB = $cCard; $c11R.Line.Color.RGB = $cWarning; $c11R.Line.Weight = 1.5
$tb11R = $s11.Shapes.AddTextbox(1, 515, 125, 375, 350)
$tb11R.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
$tb11R.TextFrame.TextRange.Text = "KEY ISSUES IDENTIFIED AND RESOLVED`n`nIssue 1: Data Synchronization Lag`n- Lag between collection and processing caused delayed alert delivery during high load.`n- Solution: Optimized DB queries and indexed metric timestamps.`n`nIssue 2: UI Responsiveness Under Heavy Reporting`n- UI rendered slowly when fetching massive log sets.`n- Solution: Implemented paginated fetching and asynchronous AJAX rendering."
$tb11R.TextFrame.TextRange.Font.Name = 'Arial'; $tb11R.TextFrame.TextRange.Font.Size = 11.5; $tb11R.TextFrame.TextRange.Font.Color.RGB = $cLight

# ==========================================
# SLIDE 12: TEST EXECUTION MATRIX
# ==========================================
$s12 = $pres.Slides.Add(12, 12)
Add-Header $s12 'TEST RESULTS' 'Test Cases and Validation Matrix'
Add-Notes $s12 'This matrix highlights the formal test execution results. 9 out of 10 primary test cases passed with flying colors across authentication, live dashboard updates, threshold alerting, user management, and report exports. TC007 (extreme load stress test) was de-scoped for future cloud scale testing.'

$tShape12 = $s12.Shapes.AddTable(11, 5, 50, 110, 860, 380)
$table12 = $tShape12.Table
$colWidths12 = @(80, 220, 220, 220, 120)
for ($i = 0; $i -lt 5; $i++) { $table12.Columns.Item($i+1).Width = $colWidths12[$i] }

$headers12 = @('Test ID', 'Description', 'Expected Result', 'Actual Result', 'Status')
$rows12 = @(
    @('TC001', 'Validate login (valid)', 'User logs in successfully', 'Logged in and redirected', 'PASS'),
    @('TC002', 'Validate login (invalid)', 'Show error message', 'Failed with correct error', 'PASS'),
    @('TC003', 'Real-time metric updates', 'Dashboard displays live data', 'Live charts update dynamically', 'PASS'),
    @('TC004', 'CPU threshold alert', 'Trigger alert on CPU > limit', 'Alert banner and email sent', 'PASS'),
    @('TC005', 'Validate alert config', 'Save and apply thresholds', 'Thresholds updated in DB', 'PASS'),
    @('TC006', 'Generate 24h report', 'Generate report with valid data', 'Report generated accurately', 'PASS'),
    @('TC007', 'High data load stress test', 'Maintain system performance', 'Deferred to cloud phase', 'DE-SCOPED'),
    @('TC008', 'Validate user management', 'Add new user with role', 'User created and authenticated', 'PASS'),
    @('TC009', 'Validate data retention', 'Data persists after re-login', 'Data persisted accurately', 'PASS'),
    @('TC010', 'Export report functionality', 'Export report to text/PDF', 'Report exported in format', 'PASS')
)

for ($c = 1; $c -le 5; $c++) {
    $cell = $table12.Cell(1, $c)
    $cell.Shape.Fill.Solid(); $cell.Shape.Fill.ForeColor.RGB = $cCard
    $cell.Shape.TextFrame.TextRange.Text = $headers12[$c-1]
    $cell.Shape.TextFrame.TextRange.Font.Name = 'Arial'; $cell.Shape.TextFrame.TextRange.Font.Size = 9.5; $cell.Shape.TextFrame.TextRange.Font.Bold = [Microsoft.Office.Core.MsoTriState]::msoTrue; $cell.Shape.TextFrame.TextRange.Font.Color.RGB = $cPrimary
}

for ($r = 1; $r -le 10; $r++) {
    for ($c = 1; $c -le 5; $c++) {
        $cell = $table12.Cell(($r+1), $c)
        $cell.Shape.Fill.Solid(); $cell.Shape.Fill.ForeColor.RGB = $cDark
        $txt = $rows12[$r-1][$c-1]
        $cell.Shape.TextFrame.TextRange.Text = $txt
        $cell.Shape.TextFrame.TextRange.Font.Name = 'Arial'; $cell.Shape.TextFrame.TextRange.Font.Size = 8.5; $cell.Shape.TextFrame.TextRange.Font.Color.RGB = $cLight
        if ($c -eq 5) {
            if ($txt -eq 'PASS') { $cell.Shape.TextFrame.TextRange.Font.Color.RGB = $cSuccess; $cell.Shape.TextFrame.TextRange.Font.Bold = [Microsoft.Office.Core.MsoTriState]::msoTrue }
            else { $cell.Shape.TextFrame.TextRange.Font.Color.RGB = $cWarning; $cell.Shape.TextFrame.TextRange.Font.Bold = [Microsoft.Office.Core.MsoTriState]::msoTrue }
        }
    }
}

# ==========================================
# SLIDE 13: KEY RESULTS & IMPACT
# ==========================================
$s13 = $pres.Slides.Add(13, 12)
Add-Header $s13 'RESULTS AND IMPACT' 'Key Findings and Business Value'
Add-Notes $s13 'The key results demonstrate immense practical value: anomaly detection speed under 2 seconds, proactive crash prevention, 100% savings on commercial license costs, and empowering administrators with an AI-assisted management portal at LTM Bhubaneswar.'

$cards13 = @(
    @{ Left=50;  Title='Rapid Alert Dispatch'; Text="Reduced Mean Time to Detect (MTTD) metric anomalies to under 2 seconds, enabling immediate intervention." },
    @{ Left=345; Title='Downtime Prevention'; Text="Early warnings for CPU and Memory bottlenecks prevented severe server crashes in simulated production runs." },
    @{ Left=640; Title='Substantial Savings'; Text="Saved 100% on software licensing fees by leveraging PHP, MySQL, Apache, and open-source JS libraries." }
)

foreach ($cd in $cards13) {
    $card = $s13.Shapes.AddShape(1, $cd.Left, 110, 270, 260)
    $card.Fill.Solid(); $card.Fill.ForeColor.RGB = $cCard; $card.Line.Color.RGB = $cSuccess; $card.Line.Weight = 1.5
    
    $tbC = $s13.Shapes.AddTextbox(1, ($cd.Left + 15), 125, 240, 230)
    $tbC.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
    $tbC.TextFrame.TextRange.Text = $cd.Title.ToUpper() + "`n`n" + $cd.Text
    $tbC.TextFrame.TextRange.Font.Name = 'Arial'; $tbC.TextFrame.TextRange.Font.Size = 12; $tbC.TextFrame.TextRange.Font.Color.RGB = $cLight
}

$c13B = $s13.Shapes.AddShape(1, 50, 390, 860, 100)
$c13B.Fill.Solid(); $c13B.Fill.ForeColor.RGB = $cCard; $c13B.Line.Color.RGB = $cSecondary; $c13B.Line.Weight = 1.5
$tb13B = $s13.Shapes.AddTextbox(1, 70, 400, 820, 80)
$tb13B.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
$tb13B.TextFrame.TextRange.Text = "ORGANIZATIONAL VALUE FOR LTM BHUBANESWAR:`nProvides an enterprise-ready internal monitoring tool equipping system administrators with real-time health visibility, AI-driven troubleshooting assistance, automated DB backup management, and compliance reporting."
$tb13B.TextFrame.TextRange.Font.Name = 'Arial'; $tb13B.TextFrame.TextRange.Font.Size = 12; $tb13B.TextFrame.TextRange.Font.Color.RGB = $cWhite

# ==========================================
# SLIDE 14: FUTURE ENHANCEMENTS
# ==========================================
$s14 = $pres.Slides.Add(14, 12)
Add-Header $s14 'FUTURE WORK' 'Roadmap for Future Enhancements'
Add-Notes $s14 'Looking ahead, future work will focus on integrating predictive Machine Learning models to forecast server issues before they happen, building a native mobile app for push notifications, expanding third-party integrations like Slack/PagerDuty, and adding Multi-Factor Authentication.'

$c14L = $s14.Shapes.AddShape(1, 50, 110, 415, 380)
$c14L.Fill.Solid(); $c14L.Fill.ForeColor.RGB = $cCard; $c14L.Line.Color.RGB = $cPrimary; $c14L.Line.Weight = 1.5
$tb14L = $s14.Shapes.AddTextbox(1, 70, 125, 375, 350)
$tb14L.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
$tb14L.TextFrame.TextRange.Text = "1. ADVANCED MACHINE LEARNING`nImplement ML predictive algorithms (Random Forest / ARIMA) to forecast potential server failures 24-48 hours before occurrence.`n`n2. NATIVE MOBILE APPLICATION`nDevelop iOS and Android companion apps with push notifications for system administrators to manage alerts on the go."
$tb14L.TextFrame.TextRange.Font.Name = 'Arial'; $tb14L.TextFrame.TextRange.Font.Size = 12; $tb14L.TextFrame.TextRange.Font.Color.RGB = $cLight

$c14R = $s14.Shapes.AddShape(1, 495, 110, 415, 380)
$c14R.Fill.Solid(); $c14R.Fill.ForeColor.RGB = $cCard; $c14R.Line.Color.RGB = $cSuccess; $c14R.Line.Weight = 1.5
$tb14R = $s14.Shapes.AddTextbox(1, 515, 125, 375, 350)
$tb14R.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
$tb14R.TextFrame.TextRange.Text = "3. ECOSYSTEM INTEGRATIONS`nExpand webhook integration capabilities to include Slack, Microsoft Teams, PagerDuty, and ServiceNow.`n`n4. HARDENED SECURITY FEATURES`nEnforce Multi-Factor Authentication (MFA), hardware token keys, and end-to-end metric payload encryption."
$tb14R.TextFrame.TextRange.Font.Name = 'Arial'; $tb14R.TextFrame.TextRange.Font.Size = 12; $tb14R.TextFrame.TextRange.Font.Color.RGB = $cLight

# ==========================================
# SLIDE 15: CONCLUSION & DEFENSE
# ==========================================
$s15 = $pres.Slides.Add(15, 12)
Add-Header $s15 'CONCLUSION AND DEFENSE' 'Conclusion and Q and A Session'
Add-Notes $s15 'In conclusion, the Proactive Server Monitoring and Alerts project successfully achieves all target objectives of the MTech Software Engineering degree program. Thank you for your time and guidance. I am now ready for your questions and discussion.'

$b15 = $s15.Shapes.AddShape(1, 330, 120, 300, 30)
$b15.Fill.Solid(); $b15.Fill.ForeColor.RGB = $cCard; $b15.Line.Color.RGB = $cSuccess; $b15.Line.Weight = 1.5
$b15.TextFrame.TextRange.Text = 'Project Successfully Completed'
$b15.TextFrame.TextRange.Font.Name = 'Arial'; $b15.TextFrame.TextRange.Font.Size = 11; $b15.TextFrame.TextRange.Font.Bold = [Microsoft.Office.Core.MsoTriState]::msoTrue; $b15.TextFrame.TextRange.Font.Color.RGB = $cSuccess; $b15.TextFrame.TextRange.ParagraphFormat.Alignment = 2

$tb15Title = $s15.Shapes.AddTextbox(1, 50, 165, 860, 50)
$tb15Title.TextFrame.TextRange.Text = 'Thank You!'
$tb15Title.TextFrame.TextRange.Font.Name = 'Arial'; $tb15Title.TextFrame.TextRange.Font.Size = 32; $tb15Title.TextFrame.TextRange.Font.Bold = [Microsoft.Office.Core.MsoTriState]::msoTrue; $tb15Title.TextFrame.TextRange.Font.Color.RGB = $cWhite; $tb15Title.TextFrame.TextRange.ParagraphFormat.Alignment = 2

$tb15Sub = $s15.Shapes.AddTextbox(1, 100, 225, 760, 60)
$tb15Sub.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
$tb15Sub.TextFrame.TextRange.Text = 'The Proactive Server Monitoring and Alerts system fulfills all requirements of the MTech Software Engineering dissertation, delivering a robust, cost-effective, and scalable solution.'
$tb15Sub.TextFrame.TextRange.Font.Name = 'Arial'; $tb15Sub.TextFrame.TextRange.Font.Size = 13; $tb15Sub.TextFrame.TextRange.Font.Color.RGB = $cMuted; $tb15Sub.TextFrame.TextRange.ParagraphFormat.Alignment = 2

$c15 = $s15.Shapes.AddShape(1, 100, 310, 760, 160)
$c15.Fill.Solid(); $c15.Fill.ForeColor.RGB = $cCard; $c15.Line.Color.RGB = $cPrimary; $c15.Line.Weight = 1.5

$tb15Box = $s15.Shapes.AddTextbox(1, 120, 330, 720, 120)
$tb15Box.TextFrame.WordWrap = [Microsoft.Office.Core.MsoTriState]::msoTrue
$tb15Box.TextFrame.TextRange.Text = "READY FOR QUESTIONS AND DISCUSSION`n`nOpen for questions from Supervisor Sunil Kumar Seth, Additional Examiner Bishnu Nr. Panigrahi, and the BITS Pilani evaluation panel."
$tb15Box.TextFrame.TextRange.Font.Name = 'Arial'; $tb15Box.TextFrame.TextRange.Font.Size = 14; $tb15Box.TextFrame.TextRange.Font.Color.RGB = $cWhite; $tb15Box.TextFrame.TextRange.ParagraphFormat.Alignment = 2

# Save presentation to Workspace and Desktop
$outPath1 = "c:\xampp\htdocs\Code\Server\Server\Proactive_Server_Monitoring_Viva_Presentation.pptx"
$userDesktop = [System.IO.Path]::Combine([System.Environment]::GetFolderPath("Desktop"), "Proactive_Server_Monitoring_Viva_Presentation.pptx")

Write-Host "Saving presentation to workspace: $outPath1"
$pres.SaveAs($outPath1)

Write-Host "Saving copy to Desktop: $userDesktop"
$pres.SaveAs($userDesktop)

$pres.Close()
$app.Quit()

Write-Host "SUCCESS! Presentation generated natively via Microsoft PowerPoint."
