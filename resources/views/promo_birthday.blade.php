<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>HompimPlay — Promo Birthday</title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link rel="shortcut icon" type="image/x-icon" sizes="32x32" href="{{ url('assets') }}/home/logo-color.png">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',sans-serif;background:#f5f0eb;color:#1a1209;min-height:100vh;}

/* Hero */
.hero-banner{position:relative;width:100%;max-width:450px;margin:0 auto 20px;height:400px;overflow:hidden;border-radius:0 0 18px 18px;}
.hero-banner img{width:100%;height:100%;object-fit:cover;transform:scale(1.05);}
.hero-overlay{position:absolute;inset:0;background:linear-gradient(to bottom,rgba(0,0,0,.35),rgba(0,0,0,.15),rgba(0,0,0,.55));}
.hero-content{position:absolute;bottom:14px;left:16px;right:16px;color:#fff;}
.hero-title{font-family:'DM Serif Display',serif;font-size:20px;line-height:1.2;letter-spacing:.2px;}
.hero-sub{font-size:13px;opacity:.9;margin-top:4px;}
@media (max-width:380px){
  .hero-banner{height:300px;}
  .hero-title{font-size:18px;}
}

.body-wrap{max-width:480px;margin:0 auto;padding:0 16px 32px;}

/* Countdown */
.countdown-card{background:linear-gradient(135deg,#b4622a,#8a4318);color:#fff;border-radius:14px;padding:22px 16px;text-align:center;box-shadow:0 6px 18px rgba(180,98,42,.25);}
.countdown-card.ended{background:linear-gradient(135deg,#8a7d6e,#5f5548);box-shadow:none;}
.cd-title{font-family:'DM Serif Display',serif;font-size:20px;line-height:1.25;}
.cd-label{font-size:13px;opacity:.9;margin:6px 0 16px;letter-spacing:.3px;}
.cd-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;}
.cd-box{background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.25);border-radius:10px;padding:12px 4px;}
.cd-box span{display:block;font-family:'DM Serif Display',serif;font-size:28px;line-height:1;font-variant-numeric:tabular-nums;}
.cd-box small{display:block;font-size:11px;opacity:.85;margin-top:6px;text-transform:uppercase;letter-spacing:.8px;}
.cd-range{font-size:12px;opacity:.9;margin-top:14px;}

/* Catatan */
.cashier-note{background:#fff8e1;border:1.5px solid #f5c97a;border-radius:10px;padding:14px 16px;margin-top:14px;font-size:13px;color:#5a3e00;line-height:1.6;}
.cashier-note-title{font-family:'DM Serif Display',serif;font-size:14px;color:#78450a;margin-bottom:6px;letter-spacing:.2px;}

/* =========================
   SWIPE TO CLAIM
========================= */
.swipe-claim {
  margin-top: 16px;
  position: relative;
}

.swipe-track {
  position: relative;
  height: 58px;
  background: #eadfd5;
  border: 1px solid #d8c8bb;
  border-radius: 14px;
  overflow: hidden;
  user-select: none;
  touch-action: pan-y;
}

.swipe-text {
  position: absolute;
  inset: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  padding-left: 58px;
  color: #795b45;
  font-size: 13px;
  font-weight: 600;
  pointer-events: none;
}

.swipe-text::after {
  content: "→";
  margin-left: 6px;
  font-size: 18px;
  animation: swipeHint 1.2s infinite;
}

.swipe-button {
  position: absolute;
  top: 4px;
  left: 4px;
  width: 50px;
  height: 50px;
  border: 0;
  border-radius: 11px;
  background: linear-gradient(135deg, #b4622a, #8a4318);
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  cursor: grab;
  box-shadow: 0 3px 8px rgba(0,0,0,.18);
  z-index: 2;
  touch-action: none;
  transition: background .2s, transform .2s;
}

.swipe-button:active {
  cursor: grabbing;
}

.swipe-claim.success .swipe-track {
  background: #e3f4e8;
  border-color: #9ed1ad;
}

.swipe-claim.success .swipe-button {
  background: #2e8b57;
  cursor: default;
}

.swipe-claim.success .swipe-text {
  color: #287344;
  font-weight: 700;
}

.swipe-claim.success .swipe-text::after {
  content: "";
  animation: none;
}

.swipe-success {
  display: none;
  margin-top: 10px;
  padding: 12px 14px;
  border-radius: 10px;
  background: #e8f7ec;
  border: 1px solid #a8d9b5;
  color: #26733e;
  font-size: 13px;
  line-height: 1.5;
}

.swipe-success.show {
  display: block;
  animation: successIn .3s ease;
}

@keyframes swipeHint {
  0%, 100% {
    transform: translateX(0);
    opacity: .5;
  }
  50% {
    transform: translateX(5px);
    opacity: 1;
  }
}

@keyframes successIn {
  from {
    opacity: 0;
    transform: translateY(5px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.swipe-disabled {
  opacity: .5;
  pointer-events: none;
}

.swipe-claim.swipe-locked:not(.success) .swipe-track {
  background: #e6e0da;
  border-color: #d3cac1;
}
.swipe-claim.swipe-locked:not(.success) .swipe-button {
  background: #a89d92;
  cursor: not-allowed;
  box-shadow: none;
  pointer-events: none;
}
.swipe-claim.swipe-locked:not(.success) .swipe-text {
  color: #9a8f84;
}
.swipe-claim.swipe-locked:not(.success) .swipe-text::after {
  content: "";
  animation: none;
}
</style>
</head>
<body>

<div class="hero-banner">
  <img src="{{ url('assets') }}/home/banner-promo-hompimplay.webp" alt="Banner Promo" />
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <div class="hero-title">Promo Spesial Ulang Tahun Anak dari HomPim Play</div>
    {{-- <div class="hero-sub">Dapatkan free 1 Tiket Terusan khusus untuk anda</div> --}}
  </div>
</div>

<div class="body-wrap">
    <div class="swipe-success" id="swipeSuccess">
        🎉 <strong>Promo berhasil diklaim!</strong><br>
        Tunjukkan voucher ini kepada kasir HomPim Play untuk mendapatkan
        <strong>Free 1 Tiket</strong>.
    </div>

    <div class="countdown-card" id="countdownCard">
        <div class="cd-title">Dapatkan 1 Tiket Terusan Gratis khusus untuk anak Anda yang berulang tahun!</div>
        <div class="cd-label" id="cdLabel">Promo berakhir dalam</div>
        <div class="cd-grid">
        <div class="cd-box"><span id="cdD">00</span><small>Hari</small></div>
        <div class="cd-box"><span id="cdH">00</span><small>Jam</small></div>
        <div class="cd-box"><span id="cdM">00</span><small>Menit</small></div>
        <div class="cd-box"><span id="cdS">00</span><small>Detik</small></div>
        </div>
        <div class="cd-range" id="cdRange"></div>
    </div>

    <div class="cashier-note">
        <div class="cashier-note-title">Catatan :</div>
        Validasi voucher ini dan tunjukkan kepada kasir <strong>HomPim Play</strong> 
        selama periode promo untuk mendapatkan <strong>1 Tiket Terusan Anak Gratis</strong>. 
        Promo berlaku disertai dengan pembelian minimal <strong>1 Tiket Terusan Anak/Dewasa</strong>
        serta menunjukkan kartu identitas sebagai bukti tanggal ulang tahun. 
        Voucher hanya bisa diklaim 1x pada saat tanggal kedatangan ke <strong>HomPim Play</strong>.
    </div>

    <div class="swipe-claim swipe-locked" id="swipeClaim">
        <div class="swipe-track" id="swipeTrack">
            <div class="swipe-text" id="swipeText">
            Geser di kasir untuk klaim promo
            </div>

            <button
            type="button"
            class="swipe-button"
            id="swipeButton"
            aria-label="Geser untuk klaim promo"
            >
            →
            </button>
        </div>
    </div>

</div>

<script>
    const APPS_SCRIPT_URL = "https://script.google.com/macros/s/AKfycbxXkwsDep2Ces8G6zSrIWhjOGhggXnolhhsbHnebXi2KJzfy3iyw4PBXIszTcmR2hQr5A/exec";


    // ============================================================
    // URL PARAMETER
    // ============================================================
    const params = new URLSearchParams(
        window.location.search
    );
    const nama = params.get("nama") || params.get("name");
    const noHp = params.get("no_hp") || params.get("nohp") || params.get("noHp") || params.get("hp") || params.get("phone");
    const dobParam = params.get("dob") || params.get("date_of_birth") || params.get("tgl_lahir");

    // ============================================================
    // HELPER
    // ============================================================

    const $ = (id) =>
        document.getElementById(id);

    const pad = (n) =>
        String(n).padStart(2, "0");


    // ============================================================
    // FORMAT TANGGAL
    // ============================================================

    function formatDate(date) {
        return date.toLocaleDateString(
            "id-ID",
            {
                day: "numeric",
                month: "long",
                year: "numeric",
                timeZone: "Asia/Jakarta"
            }
        );
    }

    function formatClaimDate(str) {
        const m = String(str || "").match(/^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2})/);
        if (!m) return str || "";
        const bulan = ["Januari","Februari","Maret","April","Mei","Juni","Juli",
                    "Agustus","September","Oktober","November","Desember"];
        return Number(m[3]) + " " + bulan[Number(m[2]) - 1] + " " + m[1] +
            ", " + m[4] + ":" + m[5] + " WIB";
    }


    // ============================================================
    // PARSE DATE OF BIRTH
    // ============================================================

    function parseDOB(value) {
        if (!value) {
            return null;
        }

        if (value instanceof Date && !isNaN(value.getTime())) {
            return value;
        }

        const strVal = String(value).trim();
        if (!strVal) return null;

        const months = {
            jan: 0, januari: 0, january: 0,
            feb: 1, februari: 1, february: 1,
            mar: 2, maret: 2, march: 2,
            apr: 3, april: 3,
            may: 4, mei: 4,
            jun: 5, juni: 5, june: 5,
            jul: 6, juli: 6, july: 6,
            aug: 7, ags: 7, agt: 7, agustus: 7, august: 7,
            sep: 8, sept: 8, september: 8,
            oct: 9, okt: 9, oktober: 9, october: 9,
            nov: 10, november: 10,
            dec: 11, des: 11, desember: 11, december: 11
        };

        // Format Teks: "26 Sep 2012" atau "26 September 2012"
        let matchText = strVal.match(/^(\d{1,2})[\s\-]+([A-Za-z]+)[\s\-]+(\d{4})$/);
        if (matchText) {
            const day = Number(matchText[1]);
            const mKey = matchText[2].toLowerCase();
            const year = Number(matchText[3]);
            if (months[mKey] !== undefined) {
                return new Date(year, months[mKey], day);
            }
        }

        // Format Teks: "Sep 26, 2012" atau "September 26 2012"
        matchText = strVal.match(/^([A-Za-z]+)[\s\-]+(\d{1,2})[\s\-,]+(\d{4})$/);
        if (matchText) {
            const mKey = matchText[1].toLowerCase();
            const day = Number(matchText[2]);
            const year = Number(matchText[3]);
            if (months[mKey] !== undefined) {
                return new Date(year, months[mKey], day);
            }
        }

        // Format Angka: "2012-09-26", "26-09-2012", "26/09/2012", "2012/09/26"
        const numParts = strVal.split(/[\/\-\.\s]+/);
        if (numParts.length === 3 && numParts.every(p => /^\d+$/.test(p))) {
            let p0 = Number(numParts[0]);
            let p1 = Number(numParts[1]);
            let p2 = Number(numParts[2]);

            // YYYY-MM-DD atau YYYY/MM/DD
            if (p0 >= 1900 && p0 <= 2100) {
                return new Date(p0, p1 - 1, p2);
            }
            // DD-MM-YYYY atau DD/MM/YYYY
            if (p2 >= 1900 && p2 <= 2100) {
                return new Date(p2, p1 - 1, p0);
            }
        }

        // Format ISO String ("2012-09-26T00:00:00.000Z") atau Native JS Date
        const dIso = new Date(strVal);
        if (!isNaN(dIso.getTime())) {
            if (strVal.includes('T') || strVal.includes('Z')) {
                return new Date(dIso.getUTCFullYear(), dIso.getUTCMonth(), dIso.getUTCDate());
            }
            return new Date(dIso.getFullYear(), dIso.getMonth(), dIso.getDate());
        }

        return null;
    }

    function setSwipeLocked(locked, message) {
        const claim = document.getElementById("swipeClaim");
        const text  = document.getElementById("swipeText");
        const btn   = document.getElementById("swipeButton");
        if (!claim || claim.classList.contains("success")) return;

        claim.classList.toggle("swipe-locked", locked);

        if (locked) {
            btn.style.transform = "translateX(0)";
            text.style.opacity = "1";
            text.textContent = message || "Promo belum bisa diklaim";
        } else {
            text.textContent = "Geser di kasir untuk klaim promo";
        }
    }

    // ============================================================
    // ERROR
    // ============================================================

    function showError(message) {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }

        const card = $("countdownCard");
        if (card) {
            card.classList.add("ended");
        }

        if ($("cdLabel")) {
            $("cdLabel").textContent = message;
        }

        if ($("cdRange")) {
            $("cdRange").textContent = "";
        }

        render(0);
        setSwipeLocked(true, "Promo tidak tersedia");
    }


    // ============================================================
    // RENDER COUNTDOWN
    // ============================================================

    function render(diff) {
        diff = Math.max(0, diff);

        if ($("cdD")) {
            $("cdD").textContent = pad(Math.floor(diff / 86400000));
        }

        if ($("cdH")) {
            $("cdH").textContent = pad(Math.floor(diff / 3600000) % 24);
        }

        if ($("cdM")) {
            $("cdM").textContent = pad(Math.floor(diff / 60000) % 60);
        }

        if ($("cdS")) {
            $("cdS").textContent = pad(Math.floor(diff / 1000) % 60);
        }
    }


    // ============================================================
    // COUNTDOWN
    // ============================================================

    var timer = null;

    function startCountdown(validFrom, validUntil) {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }

        function tick() {
            const now = new Date();

            // ----------------------------------------------------
            // BELUM MASUK MASA PROMO
            // ----------------------------------------------------
            if (now < validFrom) {
                setSwipeLocked(true, "Promo belum dimulai");
                if ($("cdLabel")) {
                    $("cdLabel").textContent = "Promo dimulai dalam";
                }
                if ($("countdownCard")) {
                    $("countdownCard").classList.remove("ended");
                }
                render(validFrom.getTime() - now.getTime());
                return;
            }

            // ----------------------------------------------------
            // PROMO SEDANG BERLAKU
            // ----------------------------------------------------
            if (now <= validUntil) {
                setSwipeLocked(false);
                if ($("cdLabel")) {
                    $("cdLabel").textContent = "Promo berakhir dalam";
                }
                if ($("countdownCard")) {
                    $("countdownCard").classList.remove("ended");
                }
                render(validUntil.getTime() - now.getTime());
                return;
            }

            // ----------------------------------------------------
            // PROMO SUDAH BERAKHIR
            // ----------------------------------------------------
            setSwipeLocked(true, "Masa klaim telah berakhir");
            if ($("cdLabel")) {
                $("cdLabel").textContent = "Masa klaim telah berakhir";
            }
            if ($("countdownCard")) {
                $("countdownCard").classList.add("ended");
            }
            render(0);

            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        tick();
        timer = setInterval(tick, 1000);
    }


    // ============================================================
    // SUDAH CLAIM
    // ============================================================

    function showAlreadyClaimed(claimDate) {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }

        if ($("countdownCard")) {
            $("countdownCard").style.display = "none";
        }

        if ($("swipeClaim")) {
            $("swipeClaim").classList.add("success");
        }

        if ($("swipeButton")) {
            $("swipeButton").textContent = "✓";
        }

        if ($("swipeText")) {
            $("swipeText").textContent = "Promo sudah diklaim";
        }

        const tgl = formatClaimDate(claimDate);

        if ($("swipeSuccess")) {
            $("swipeSuccess").innerHTML =
                "🎉 <strong>Promo berhasil diklaim pada " + tgl + ".</strong><br>" +
                "Mohon segera gunakan promo pada hari ini.";
            $("swipeSuccess").classList.add("show");
        }
    }


    // ============================================================
    // PROSES DATA DARI GOOGLE SHEETS / API
    // ============================================================

    function processPromo(customer) {
        console.log("Data Customer:", customer);

        const dobVal = customer.date_of_birth ||
                       customer.tanggal_lahir ||
                       customer.tgl_lahir ||
                       customer.dob ||
                       customer.dateOfBirth ||
                       customer['Date of Birth'] ||
                       customer['Tanggal Lahir'];

        const dob = parseDOB(dobVal);

        if (!dob) {
            showError("Tanggal lahir tidak valid.");
            return;
        }

        // --------------------------------------------------------
        // KALKULASI MASA PROMO BIRTHDAY (H-7 s/d H+7)
        // --------------------------------------------------------
        const now = new Date();
        const currentYear = now.getFullYear();

        const candidateYears = [currentYear - 1, currentYear, currentYear + 1];
        let chosenFrom = null;
        let chosenUntil = null;
        let activeFound = false;

        for (const yr of candidateYears) {
            const bDate = new Date(yr, dob.getMonth(), dob.getDate());

            const vFrom = new Date(bDate);
            vFrom.setDate(vFrom.getDate() - 7);
            vFrom.setHours(0, 0, 0, 0);

            const vUntil = new Date(bDate);
            vUntil.setDate(vUntil.getDate() + 7);
            vUntil.setHours(23, 59, 59, 999);

            if (now >= vFrom && now <= vUntil) {
                chosenFrom = vFrom;
                chosenUntil = vUntil;
                activeFound = true;
                break;
            }
        }

        if (!activeFound) {
            let bestDiff = Infinity;
            for (const yr of candidateYears) {
                const bDate = new Date(yr, dob.getMonth(), dob.getDate());

                const vFrom = new Date(bDate);
                vFrom.setDate(vFrom.getDate() - 7);
                vFrom.setHours(0, 0, 0, 0);

                const vUntil = new Date(bDate);
                vUntil.setDate(vUntil.getDate() + 7);
                vUntil.setHours(23, 59, 59, 999);

                if (now < vFrom) {
                    const diff = vFrom.getTime() - now.getTime();
                    if (diff < bestDiff) {
                        bestDiff = diff;
                        chosenFrom = vFrom;
                        chosenUntil = vUntil;
                    }
                }
            }

            if (!chosenFrom) {
                const bDate = new Date(currentYear, dob.getMonth(), dob.getDate());
                chosenFrom = new Date(bDate);
                chosenFrom.setDate(chosenFrom.getDate() - 7);
                chosenFrom.setHours(0, 0, 0, 0);

                chosenUntil = new Date(bDate);
                chosenUntil.setDate(chosenUntil.getDate() + 7);
                chosenUntil.setHours(23, 59, 59, 999);
            }
        }

        const validFrom = chosenFrom;
        const validUntil = chosenUntil;

        if ($("cdRange")) {
            $("cdRange").textContent =
                "Masa klaim: " +
                formatDate(validFrom) +
                " – " +
                formatDate(validUntil);
        }

        // --------------------------------------------------------
        // CEK STATUS KLAIM
        // --------------------------------------------------------
        const status = String(
            customer.status_klaim || customer.status || customer.statusKlaim || customer['Status Klaim'] || customer['status_claim'] || ""
        ).trim().toLowerCase();

        if (status === "sudah klaim" || status === "claimed" || status === "sudah_klaim" || status === "promo claimed") {
            showAlreadyClaimed(customer.tanggal_klaim);
            return;
        }

        // --------------------------------------------------------
        // START COUNTDOWN
        // --------------------------------------------------------
        startCountdown(validFrom, validUntil);
    }


    // ============================================================
    // LOAD GOOGLE APPS SCRIPT
    // ============================================================

    function loadPromo() {
        if (dobParam) {
            processPromo({ date_of_birth: dobParam, status_klaim: "belum" });
            return;
        }

        if (!nama || !noHp) {
            showError("Parameter nama dan nomor HP tidak ditemukan.");
            return;
        }

        let hasResponded = false;

        const timeoutId = setTimeout(() => {
            if (!hasResponded) {
                hasResponded = true;
                showError("Gagal mengambil data promo. Terjadi kesalahan pada server Google Sheets.");
            }
        }, 8000);

        window.handlePromoResponse = function(result) {
            if (hasResponded) return;
            hasResponded = true;
            clearTimeout(timeoutId);

            console.log("Response Apps Script:", result);

            if (!result || !result.success) {
                showError(
                    result?.message ||
                    "Data promo tidak ditemukan."
                );
                return;
            }

            if (!result.data) {
                showError("Data promo kosong.");
                return;
            }

            processPromo(result.data);
        };

        const script = document.createElement("script");
        script.src =
            APPS_SCRIPT_URL +
            "?nama=" +
            encodeURIComponent(nama) +
            "&no_hp=" +
            encodeURIComponent(noHp) +
            "&callback=handlePromoResponse";
        script.async = true;

        script.onerror = function() {
            if (!hasResponded) {
                hasResponded = true;
                clearTimeout(timeoutId);
                showError("Gagal menghubungi Google Sheets.");
            }
        };

        document.body.appendChild(script);
    }


    // ============================================================
    // START
    // ============================================================

    loadPromo();

</script>

<script>
// ============================================================
// SWIPE TO CLAIM
// ============================================================

const swipeClaim  = document.getElementById("swipeClaim");
const swipeTrack  = document.getElementById("swipeTrack");
const swipeButton = document.getElementById("swipeButton");
const swipeText   = document.getElementById("swipeText");
const swipeSuccess = document.getElementById("swipeSuccess");
const countDown = document.getElementById("countdownCard");

let isDragging = false;
let startX = 0;
let currentX = 0;

function getMaxX() {
  return swipeTrack.clientWidth - swipeButton.offsetWidth - 8;
}

function updateSwipe(x) {
  const maxX = getMaxX();

  currentX = Math.max(0, Math.min(x, maxX));

  swipeButton.style.transform =
    `translateX(${currentX}px)`;

  // Text sedikit memudar ketika tombol digeser
  const progress = currentX / maxX;
  swipeText.style.opacity = String(1 - progress * 0.6);
}

function startSwipe(e) {
  // Jangan bisa swipe kalau promo sudah diklaim
  if (swipeClaim.classList.contains("success")) return;

  isDragging = true;

  const point = e.touches ? e.touches[0] : e;

  startX = point.clientX - currentX;

  swipeButton.setPointerCapture?.(e.pointerId);
}

function moveSwipe(e) {
  if (!isDragging) return;

  const point = e.touches ? e.touches[0] : e;

  const x = point.clientX - startX;

  updateSwipe(x);
}

function endSwipe() {
  if (!isDragging) return;

  isDragging = false;

  const maxX = getMaxX();

  // Jika sudah melewati 80%, dianggap berhasil
  if (currentX >= maxX * 0.8) {
    claimPromo();
  } else {
    // Kembali ke posisi awal
    swipeButton.style.transition = "transform .25s ease";
    updateSwipe(0);

    setTimeout(() => {
      swipeButton.style.transition = "";
    }, 250);
  }
}

function claimPromo() {
  if (typeof timer !== "undefined" && timer) {
    clearInterval(timer);
    timer = null;
  }

  const maxX = getMaxX();

  // Pastikan tombol sampai ujung
  swipeButton.style.transition = "transform .2s ease";
  updateSwipe(maxX);

  swipeClaim.classList.add("success");
  swipeButton.textContent = "✓";
  swipeText.textContent = "Proses klaim...";

  window.handleClaimResponse = function(result) {
    console.log("Claim Response Apps Script:", result);

    // Sudah pernah diklaim (misalnya dibuka di perangkat lain)
    if (result && !result.success && result.claim_date) {
        swipeClaim.classList.remove("success");
        showAlreadyClaimed(result.claim_date);
        return;
    }

    if (!result || !result.success) {
        swipeClaim.classList.remove("success");
        swipeButton.textContent = "→";
        swipeText.textContent =
            result?.message || "Promo gagal diklaim.";
        return;
    }

    swipeText.textContent = "Promo berhasil diklaim";
    if (document.getElementById("countdownCard")) {
        document.getElementById("countdownCard").style.display = "none";
    }
    if (swipeSuccess) {
        const tgl = formatClaimDate(result.claim_date);
        swipeSuccess.innerHTML =
            "🎉 <strong>Promo berhasil diklaim!</strong><br>" +
            (tgl ? "Diklaim pada <strong>" + tgl + "</strong>.<br>" : "") +
            "Tunjukkan voucher ini kepada kasir HomPim Play untuk mendapatkan " +
            "<strong>Free 1 Tiket Terusan</strong>.";
        swipeSuccess.classList.add("show");
    }
  };

  if (typeof APPS_SCRIPT_URL !== "undefined" && APPS_SCRIPT_URL && nama && noHp) {
    const script = document.createElement("script");
    script.src =
      APPS_SCRIPT_URL +
      "?action=claim" +
      "&nama=" + encodeURIComponent(nama) +
      "&no_hp=" + encodeURIComponent(noHp) +
      "&callback=handleClaimResponse";
    script.async = true;
    script.onerror = function() {
        swipeClaim.classList.remove("success");
        swipeButton.textContent = "→";
        swipeText.textContent = "Gagal menghubungi server. Coba lagi.";
        if (swipeSuccess) {
            swipeSuccess.classList.remove("show");
        }
    };
    document.body.appendChild(script);
  } else {
    swipeText.textContent = "Promo berhasil diklaim";
    if (document.getElementById("countdownCard")) {
      document.getElementById("countdownCard").style.display = "none";
    }
    if (swipeSuccess) {
      swipeSuccess.classList.add("show");
    }
  }

  setTimeout(() => {
    swipeButton.style.transition = "";
  }, 200);

  /*
   * ========================================================
   * Kalau nanti ingin menyimpan klaim ke Laravel:
   *
   * fetch('/promo/claim', {
   *   method: 'POST',
   *   headers: {
   *     'Content-Type': 'application/json',
   *     'X-CSRF-TOKEN': '{{ csrf_token() }}'
   *   },
   *   body: JSON.stringify({
   *     promo_from: PROMO.valid_from,
   *     promo_until: PROMO.valid_until
   *   })
   * })
   * .then(response => response.json())
   * .then(data => {
   *   console.log(data);
   * });
   * ========================================================
   */
}


// Pointer events — cocok untuk mouse + touch
swipeButton.addEventListener("pointerdown", startSwipe);
swipeButton.addEventListener("pointermove", moveSwipe);
swipeButton.addEventListener("pointerup", endSwipe);
swipeButton.addEventListener("pointercancel", endSwipe);


// Mencegah drag gambar/elemen browser
swipeButton.addEventListener("dragstart", e => {
  e.preventDefault();
});
</script>

</body>
</html>