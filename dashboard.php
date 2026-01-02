<?php
// ----------------------------
// Session lifetime (6 hours)
// ----------------------------
ini_set('session.gc_maxlifetime', 6 * 60 * 60);
ini_set('session.cookie_lifetime', 6 * 60 * 60);
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);

// ----------------------------
// Auto-detect HTTPS
// ----------------------------
$isHttps = false;

if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    $isHttps = true;
}

if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) &&
    $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
    $isHttps = true;
}

ini_set('session.cookie_secure', $isHttps ? 1 : 0);

// ----------------------------
// Start session
// ----------------------------
session_start();

$timeout = 6 * 60 * 60; // 6 hours

// ----------------------------
// Auto logout on inactivity
// ----------------------------
if (isset($_SESSION['last_activity']) &&
    (time() - $_SESSION['last_activity']) > $timeout) {

    session_unset();
    session_destroy();
    header("Location: index?expired=1");
    exit;
}

// ----------------------------
// Auth check
// ----------------------------
if (!isset($_SESSION["user_id"])) {
    header("Location: index");
    exit;
}

// ----------------------------
// Refresh activity timestamp
// ----------------------------
$_SESSION['last_activity'] = time();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lala-Land Checkin - Dashboard</title>

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <style>
        body, html {
            height: 100%;
            margin: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Poppins', sans-serif;
            overflow: scroll;
            background-color: #6a6cd0;
        }
        .dashboard-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 20px;
        }
        .header {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 15px 20px;
            margin-bottom: 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo-text {
            font-size: 1.8rem;
            font-weight: 900;
            background: linear-gradient(90deg, #4a6cf7, #ff6b6b, #feca57, #48dbfb, #9c88ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .checkin-count {
            font-size: 1.1rem;
            font-weight: 600;
            color: #667eea;
        }
        .scan-button {
            border-radius: 50px;
            padding: 20px;
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(45deg, #ff6b6b, #feca57);
            border: none;
            color: white;
            box-shadow: 0 15px 30px rgba(255, 107, 107, 0.4);
            transition: all 0.4s;
            margin: auto;
            width: 100%;
            max-width: 400px;
            margin-bottom: 70px;
        }
        .scan-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(255, 107, 107, 0.5);
        }
        .response-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            padding: 25px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 400px;
            margin: 0 auto 20px;
            display: none;
            animation: fadeIn 0.5s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .success { background: linear-gradient(135deg, #28a745, #20c997); color: white; }
        .already { background: linear-gradient(135deg, #ffc107, #fd7e14); color: #212529; }
        .not-started, .expired { background: linear-gradient(135deg, #dc3545, #c82333); color: white; }
        .invalid { background: linear-gradient(135deg, #6c757d, #495057); color: white; }

        .logout-btn {
            background: none;
            border: none;
            color: #dc3545;
            font-weight: 600;
            transition: color 0.3s;
        }
        .logout-btn:hover {
            color: #bd2130;
        }

        /* Fullscreen scanner overlay */
        #camera-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.95);
            z-index: 999;
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        #reader {
            width: 90%;
            max-width: 400px;
        }

        #close-camera {
            position: absolute;
            top: 20px;
            right: 20px;
            background: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .e5 { color: #e5e5e5; }

        .btn-primary{background: linear-gradient(45deg, #ff6b6b, #feca57);
                border: none;}
    </style>
</head>

<body>
<div class="dashboard-container">

    <div class="header">
        <div class="d-flex align-items-center justify-content-between w-100">
            <h1 class="logo-text mb-0">
                <img src="logo1.jpg" style="width:50px; border-radius:50%" />
            </h1>

            <button onclick="window.location='logout.php'" class="logout-btn btn btn-danger" id="logoutBtn">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </button>
        </div>
    </div>

    <div style="background:#fff; padding:20px; border-radius:15px" class="mt-3 mb-5">
        <span class="checkin-count me-3" id="checkinCount">Checked In Today: 0</span>
    </div>

    <div class="response-card" id="responseCard">
        <h3 class="response-title" id="responseTitle"></h3>
        <div class="response-details" id="responseDetails"></div>
    </div>

    <button class="scan-button btn" id="scanButton">
        <i class="bi bi-qr-code-scan me-2"></i> Scan Ticket
    </button>

    <button class="btn btn-light w-100 mt-2" 
            style="border-radius: 50px; font-weight:600;margin-top: -50px !important;margin-bottom:60px"
            data-bs-toggle="modal"
            data-bs-target="#manualModal">
        <i class="bi bi-keyboard me-2"></i> Type Code Manually
    </button>


</div>

<!-- Camera Overlay -->
<div id="camera-overlay">
    <button id="close-camera"><i class="bi bi-x-lg"></i></button>
    <div id="reader"></div>
    <div class="overlay-text">Position QR Code in Frame</div>
</div>







<!-- Manual Code Entry Modal -->
<div class="modal fade" id="manualModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:20px;">
      
      <div class="modal-header">
        <h5 class="modal-title fw-bold">
          <i class="bi bi-keyboard"></i> Enter Ticket Code
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input id="manualCodeInput" 
               class="form-control form-control-lg text-center"
               maxlength="5"
               placeholder="ABCDE"
               style="font-size:2rem; font-weight:700; text-transform:uppercase; border-radius:15px;">
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary fw-bold" id="manualSubmitBtn">
          <i class="bi bi-check-circle"></i> Submit
        </button>
      </div>

    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const API_URL = "checkin.php";
let checkinCount = 0;
document.getElementById("checkinCount").textContent = `Checked In Today: ${checkinCount}`;

const scanButton = document.getElementById("scanButton");
const cameraOverlay = document.getElementById("camera-overlay");

scanButton.addEventListener("click", startScanner);
document.getElementById("close-camera").addEventListener("click", stopScanner);

let html5Qr;
let scanTimeout = null;
let lastValidFrame = null;
let stableCount = 0;
let SCAN_CONFIDENCE = 3; // require 3 confirmations
let SCAN_TIMEOUT = 1500; // allow 1.5s of reading before giving up

function startScanner() {
    cameraOverlay.style.display = "flex";

    html5Qr = new Html5Qrcode("reader");

    html5Qr
        .start(
            { facingMode: "environment" },
            {
                fps: 30, // higher frame rate = faster locking
                qrbox: { width: 330, height: 330 },
                aspectRatio: 1.0,
                disableFlip: false,
                formatsToSupport: [
                    Html5QrcodeSupportedFormats.QR_CODE,
                    Html5QrcodeSupportedFormats.DATA_MATRIX,
                    Html5QrcodeSupportedFormats.AZTEC,
                    Html5QrcodeSupportedFormats.PDF_417,
                    Html5QrcodeSupportedFormats.CODE_128,
                    Html5QrcodeSupportedFormats.CODE_39
                ]
            },

            /** SUCCESS CALLBACK: called on every detected frame */
            decodedText => {
                const code = decodedText.trim().toUpperCase();

                // Ignore garbage reads early
                if (!/^[A-Z0-9]{5}$/.test(code)) {
                    stableCount = 0;
                    return;
                }

                // If same code shows up repeatedly → High confidence
                if (lastValidFrame === code) {
                    stableCount++;
                } else {
                    lastValidFrame = code;
                    stableCount = 1;
                }

                // Enough confirmations? Accept the scan
                if (stableCount >= SCAN_CONFIDENCE) {
                    acceptScan(code);
                }
            },

            /** FRAME ERROR CALLBACK */
            error => {
                // ignore normal frame errors (happens constantly)
            }
        )
        .catch(err => {
            alert("Camera access denied.");
            cameraOverlay.style.display = "none";
        });

    // Reset after inactivity
    scanTimeout = setTimeout(() => {
        stableCount = 0;
        lastValidFrame = null;
    }, SCAN_TIMEOUT);
}

function acceptScan(code) {
    // Stop scanner immediately
    html5Qr.stop().then(() => {
        cameraOverlay.style.display = "none";

        // Clear timers & locks
        if (scanTimeout) clearTimeout(scanTimeout);
        stableCount = 0;
        lastValidFrame = null;

        // Process code
        processScan(code);
    });
}

function stopScanner() {
    return new Promise(resolve => {
        if (html5Qr) {
            html5Qr.stop().finally(() => {
                cameraOverlay.style.display = "none";
                resolve();
            });
        } else {
            cameraOverlay.style.display = "none";
            resolve();
        }
    });
}



async function processScan(code) {
    try {
        //alert(code);
        const response = await fetch(API_URL, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ ticket_code: code })
        });

        const data = await response.json();
        showResponse(data);

        if (data.status === "success") {
            checkinCount++;
            document.getElementById("checkinCount").textContent = `Checked In Today: ${checkinCount}`;
        }

    } catch (err) {
        showResponse({ status: "invalid", message: err.message });
    }
}

function showResponse(data) {
    const card = document.getElementById("responseCard");
    const title = document.getElementById("responseTitle");
    const details = document.getElementById("responseDetails");

    card.className = "response-card";

    // Helper for table number formatting
    const getTableInfo = (value) => {
        return value && value !== "null" ? ` (Table ${value})` : "";
    };

    switch (data.status) {

        // ----------------------------
        // SUCCESS (don't hide, don't allow new scans)
        // ----------------------------
        case "success":
            card.classList.add("success");
            title.textContent = "Success! Welcome 🎉";

            details.innerHTML = `
                <strong>Event:</strong> ${data.event_name}<br>
                <strong>Class:</strong> ${data.class}${getTableInfo(data.table_number)}<br>
                <strong>Checked In:</strong> ${data.checked_in_at}
            `;

            card.style.display = "block";
            return; // Do NOT reset isProcessing, do NOT auto-hide


        // ----------------------------
        // ALREADY CHECKED IN (also persistent, no auto-hide)
        // ----------------------------
        case "already_checked_in":
            card.classList.add("already");
            title.textContent = "Already Checked In ⏰";

            details.innerHTML = `
                <strong>Event:</strong> ${data.event_name}<br>
                <strong>Class:</strong> ${data.class}${getTableInfo(data.table_number)}<br>
                <strong>Checked In:</strong> ${data.checked_in_at}
            `;

            card.style.display = "block";
            return; // Do NOT reset scanning, message stays


        // ----------------------------
        // NOT STARTED
        // ----------------------------
        case "not_started":
            card.classList.add("not-started");
            title.textContent = "Event Not Started 🚫";
            details.innerHTML = "<span class='e5'>Check-in begins on event start date.</span>";
            return; 


        // ----------------------------
        // EXPIRED
        // ----------------------------
        case "expired":
            card.classList.add("expired");
            title.textContent = "Ticket Expired ⌛";
            details.innerHTML = "<span class='e5'>Event date has passed.</span>";
            return; 


        // ----------------------------
        // INVALID or DEFAULT
        // ----------------------------
        default:
            card.classList.add("invalid");
            title.textContent = "Invalid Ticket ❌";
            details.innerHTML =  "<span class='e5'>Invalid QR Code or Ticket.</span>";
    }

    // ---------------------------------------
    // Auto-hide ONLY for non-success messages
    // ---------------------------------------
    card.style.display = "block";

}


async function loadTodayCount() {
    try {
        const response = await fetch("count_today.php");
        const data = await response.json();
        checkinCount = data.count;
        document.getElementById("checkinCount").textContent =
            `Checked In Today: ${checkinCount}`;
    } catch (e) {
        console.error("Count load error:", e);
    }
}


// Load on page start
loadTodayCount();




// Manual entry button
document.getElementById("manualSubmitBtn").addEventListener("click", () => {
    const input = document.getElementById("manualCodeInput");
    let code = input.value.trim().toUpperCase();

    if (!/^[A-Z0-9]{5}$/.test(code)) {
        alert("Invalid code format. Must be 5 letters/numbers.");
        return;
    }

    // Close modal
    const modal = bootstrap.Modal.getInstance(document.getElementById("manualModal"));
    modal.hide();

    processScan(code);
});


document.getElementById("manualModal").addEventListener("shown.bs.modal", () => {
    const input = document.getElementById("manualCodeInput");
    input.value = "";
    input.focus();
});

</script>




</body>
</html>
