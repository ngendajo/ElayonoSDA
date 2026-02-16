<?php
// Include database connection
include 'users/includes/db.php';

// ---------------------------
// 1) Selected date from URL (or today)
// ---------------------------
$selectedDate = date('Y-m-d'); // default: today

if (isset($_GET['date'])) {
    $d = $_GET['date'];

    // Validate format YYYY-MM-DD
    $dt = DateTime::createFromFormat('Y-m-d', $d);
    if ($dt && $dt->format('Y-m-d') === $d) {
        // Optional: limit date range
        if ($d >= '2000-01-01' && $d <= '2100-12-31') {
            $selectedDate = $d;
        }
    }
}

// Compute prev/next dates for navigation buttons
$prevDate = date('Y-m-d', strtotime($selectedDate . ' -1 day'));
$nextDate = date('Y-m-d', strtotime($selectedDate . ' +1 day'));

// ---------------------------
// 2) Fetch content for selected date
// ---------------------------
$sql = "SELECT * FROM daily_content WHERE date = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $selectedDate);
$stmt->execute();
$result = $stmt->get_result();
$todayContent = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        header {
            text-align: center;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }

        .content-card {
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            padding: 10px;
            margin-bottom: 10px;
        }

        .verse-date {
            color: #7f8c8d;
            font-size: 0.9em;
            margin-bottom: 8px;
        }

        .verse-text {
            color: #2c3e50;
            margin-bottom: 5px;
            font-size: 1.1em;
            font-weight: bold;
        }

        .verse-details {
            margin-bottom: 5px;
            color: #555;
            font-size: 0.9em;
            line-height: 1.6;
        }

        .buttons-container {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin-top: 15px;
        }

        .pdf-btn {
            background-color:rgb(6, 91, 148);
            color: white;
            border: none;
            padding: 12px 10px;
            cursor: pointer;
            border-radius: 4px;
            font-weight: bold;
            transition: background-color 0.3s, transform 0.2s;
            font-size: 1em;
        }

        .pdf-btn:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
        }

        .pdf-btn:active {
            transform: translateY(0);
        }

        .no-content {
            text-align: center;
            padding: 50px 20px;
            font-size: 1.2em;
            color: #7f8c8d;
            font-style: italic;
        }

        /* Navigation Buttons (Previous / Next / Custom) */
        .nav-container{
            display:flex;
            gap:8px;
            justify-content:center;
            margin-top:10px;
            flex-wrap:wrap;
        }

        .nav-btn{
            background-color: rgb(6, 91, 148) !important;
            color:#fff;
            border:none;
            padding:10px 14px;
            cursor:pointer;
            border-radius:4px;
            font-weight:bold;
            width:85px !important;
            text-decoration:none; /* for <a> */
            display:inline-block;
            transition: background-color 0.3s, transform 0.2s;
            font-size: 0.95em;
        }

        .nav-btn:hover{
            background-color:#2980b9;
            transform: translateY(-2px);
        }

        .nav-btn:active{
            transform: translateY(0);
        }

        .custom-date-box{
            margin-top:10px;
            display:flex;
            justify-content:center;
            gap:8px;
            flex-wrap:wrap;
        }

        .custom-date-box input[type="date"]{
            padding:9px 10px;
            border:1px solid #ddd;
            border-radius:4px;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.7);
        }

        .modal-content {
            background-color: white;
            margin: 25% auto;
            padding: 20px;
            width: 85%;
            max-width: 900px;
            border-radius: 5px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            position: relative;
        }

        .close {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 28px;
            font-weight: bold;
            color: #aaa;
            cursor: pointer;
        }

        .close:hover {
            color: #333;
        }

        #pdfTitle {
            margin-bottom: 15px;
            color: #2c3e50;
            text-align: center;
            font-size: 1.3em;
        }

        #pdfContainer {
            margin-top: 5px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h5>Umurinzi wo mu ruturuturu</h5>
            <p><?php echo date('F j, Y', strtotime($selectedDate)); ?></p>

            
        </header>

        <?php if ($todayContent): ?>
            <div class="content-card">
                <div class="verse-text"><?php echo htmlspecialchars($todayContent['daily_verse']); ?></div>
                <div class="verse-details"><?php echo htmlspecialchars($todayContent['daily_verse_details']); ?></div>

                <div class="buttons-container">
                    <button class="pdf-btn"
                        onclick="openPdfViewer('<?php echo htmlspecialchars($todayContent['chapter_pdf']); ?>', '<?php echo htmlspecialchars($todayContent['daily_chapter']); ?>')">
                        Igice cy' umunsi ni <?php echo htmlspecialchars($todayContent['daily_chapter']); ?>
                    </button>

                    <button class="pdf-btn"
                        onclick="openPdfViewer('<?php echo htmlspecialchars($todayContent['ssl_pdf']); ?>', '<?php echo htmlspecialchars($todayContent['daily_ssl_title']); ?>')">
                        Ingingo y' uyu munsi ni "<?php echo htmlspecialchars($todayContent['daily_ssl_title']); ?>"
                    </button>
                </div>
                <!-- Previous / Next / Custom -->
            <div class="nav-container">
                <a class="nav-btn" href="?date=<?php echo htmlspecialchars($prevDate); ?>">Previous</a>
                <a class="nav-btn" href="?date=<?php echo htmlspecialchars($nextDate); ?>">Next</a>
            </div>
            <div class="nav-container">
                <button class="nav-btn" type="button" onclick="toggleCustomDate()">Custom</button>
            </div>
            <!-- Custom date picker (hidden by default) -->
            <div id="customDateBox" class="custom-date-box" style="display:none;">
                <input
                    type="date"
                    id="customDateInput"
                    value="<?php echo htmlspecialchars($selectedDate); ?>"
                />
                <button class="nav-btn" type="button" onclick="goToCustomDate()">Go</button>
            </div>
            </div>
        <?php else: ?>
            <div class="content-card">
                <div class="no-content">
                    Nta murongo w’Ijambo ry’Imana wongeweho kuri iyi tariki (<?php echo htmlspecialchars($selectedDate); ?>).
                    Nyamuneka hitamo indi tariki ukoresheje Previous / Next cyangwa Custom.
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- PDF Viewer Modal -->
    <div id="pdfModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closePdfViewer()">&times;</span>
            <h2 id="pdfTitle">PDF Viewer</h2>
            <div id="pdfContainer">
                <embed id="pdfViewer" src="" type="application/pdf" width="100%" height="600px">
            </div>
        </div>
    </div>

    <script>
        // -----------------------------
        // Custom date navigation
        // -----------------------------
        function toggleCustomDate() {
            const box = document.getElementById('customDateBox');
            box.style.display = (box.style.display === 'none' || box.style.display === '') ? 'flex' : 'none';
        }

        function goToCustomDate() {
            const val = document.getElementById('customDateInput').value; // YYYY-MM-DD
            if (!val) {
                alert("Please choose a date.");
                return;
            }
            window.location.href = "?date=" + encodeURIComponent(val);
        }

        // -----------------------------
        // PDF modal viewer
        // -----------------------------
        const pdfModal = document.getElementById('pdfModal');
        const pdfViewer = document.getElementById('pdfViewer');
        const pdfTitle = document.getElementById('pdfTitle');

        function openPdfViewer(pdfPath, title) {
            // Your PDFs are stored under "users/"
            pdfViewer.src = "users/" + pdfPath;
            pdfTitle.innerText = title;
            pdfModal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closePdfViewer() {
            pdfModal.style.display = 'none';
            document.body.style.overflow = 'auto';
            setTimeout(() => { pdfViewer.src = ''; }, 300);
        }

        window.onclick = function(event) {
            if (event.target === pdfModal) closePdfViewer();
        };

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') closePdfViewer();
        });
    </script>
</body>
</html>
