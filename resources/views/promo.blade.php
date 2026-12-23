<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>HompimPlay — Promo</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<!-- Favicon -->
<link rel="shortcut icon" type="image/x-icon" sizes="32x32" href="{{url('assets')}}/home/logo-color.png">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',sans-serif;background:#f5f0eb;color:#1a1209;min-height:100vh;}

.hero-banner{
  position: relative;
  width: 100%;
  max-width: 450px;
  margin: 0 auto;
  height: 400px; /* bisa kamu adjust */
  overflow: hidden;
  border-radius: 0 0 18px 18px;
  margin-bottom: 20px;
}

/* gambar full cover */
.hero-banner img{
  width: 100%;
  height: 100%;
  object-fit: cover;
  transform: scale(1.05); /* efek cinematic zoom sedikit */
}

/* gradient overlay modern */
.hero-overlay{
  position: absolute;
  inset: 0;
  background: linear-gradient(
    to bottom,
    rgba(0,0,0,0.35),
    rgba(0,0,0,0.15),
    rgba(0,0,0,0.55)
  );
}

/* teks di atas banner */
.hero-content{
  position: absolute;
  bottom: 14px;
  left: 16px;
  right: 16px;
  color: #fff;
}

.hero-title{
  font-family: 'DM Serif Display', serif;
  font-size: 20px;
  line-height: 1.2;
  letter-spacing: 0.2px;
}

.hero-sub{
  font-size: 13px;
  opacity: 0.9;
  margin-top: 4px;
}

@media (max-width: 380px){
  .hero-banner{
    height: 190px;
  }

  .hero-title{
    font-size: 18px;
  }
}

.poster-wrap {
  width: 100%;
  max-width: 480px;
  margin: 0 auto;
}

.swiper {
  width: 100%;
}

/* 👇 Force consistent height */
.swiper-slide {
  overflow: hidden;
  display: flex;
}

.swiper-slide img {
  width: 100%;
  height: 100%;
  object-fit: fit; /* 👈 key: crop nicely */
}
.body-wrap{max-width:480px;margin:0 auto;padding:0 16px 32px;}
.section-card{background:#fff;border-radius:12px;border:1px solid #e4ddd4;padding:20px;margin-top:14px;}
.section-title{font-family:'DM Serif Display',serif;font-size:17px;color:#1a1209;margin-bottom:14px;letter-spacing:0.2px;}
.field-wrap{margin-bottom:14px;}
.swipe-outer{position:relative;height:56px;background:#f0ebe4;border-radius:28px;border:1px solid #d5ccc2;overflow:hidden;user-select:none;touch-action:none;margin-top:6px;}
.swipe-label{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:500;letter-spacing:0.8px;color:#8a7d6e;pointer-events:none;transition:opacity 0.2s;}
.swipe-thumb{position:absolute;top:5px;left:5px;width:46px;height:46px;border-radius:50%;background:#b4622a;display:flex;align-items:center;justify-content:center;cursor:grab;z-index:3;touch-action:none;}
.swipe-thumb svg{width:20px;height:20px;fill:none;stroke:#fff;stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round;}
.err{font-size:11px;color:#837f7f;margin-top:4px;display:none;font-weight:500;}
.validated-box{display:none;background:#fff;border:1px solid #e4ddd4;border-radius:12px;padding:20px;margin-top:14px;text-align:center;}
.v-check{width:48px;height:48px;border-radius:50%;background:#f0fdf4;border:1.5px solid #86efac;display:flex;align-items:center;justify-content:center;margin:0 auto 10px;}
.v-check svg{width:24px;height:24px;stroke:#16a34a;stroke-width:2.5;fill:none;stroke-linecap:round;stroke-linejoin:round;}
.v-title{font-family:'DM Serif Display',serif;font-size:20px;color:#1a1209;margin-bottom:4px;}
.v-sub{font-size:13px;color:#6b5e4f;margin-bottom:12px;}
.v-detail{background:#faf8f5;border-radius:8px;padding:12px 14px;text-align:left;font-size:13px;color:#1a1209;border:1px solid #e4ddd4;}
.v-detail-row{display:flex;justify-content:space-between;padding:4px 0;}
.v-detail-row span:first-child{color:#8a7d6e;}
.v-detail-row span:last-child{font-weight:600;}
.ticket-options{display:flex;flex-direction:column;gap:10px;}
.ticket-option{display:flex;align-items:center;gap:12px;padding:12px 14px;border:1.5px solid #d5ccc2;border-radius:10px;cursor:pointer;background:#faf8f5;transition:border-color 0.18s,background 0.18s;}
.ticket-option:hover{border-color:#b4622a;background:#fef6ef;}
.ticket-option input[type=radio]{accent-color:#b4622a;width:18px;height:18px;flex-shrink:0;}
.ticket-option.selected{border-color:#b4622a;background:#fef6ef;}
.ticket-option-label{font-size:15px;color:#1a1209;font-weight:500;}
.ticket-option-price{font-size:12px;color:#b4622a;margin-top:2px;font-weight:600;}
.cashier-note{background:#fff8e1;border:1.5px solid #f5c97a;border-radius:10px;padding:14px 16px;margin-top:14px;font-size:13px;color:#5a3e00;line-height:1.6;}
.cashier-note-title{font-family:'DM Serif Display',serif;font-size:14px;color:#78450a;margin-bottom:6px;letter-spacing:0.2px;}
</style>
</head>
<body>
  
@php
    $voucher = request()->query('voucher', '20');

    $voucherBanner = match ($voucher) {
        '20' => '20%',
        '30' => '30%',
        '100' => 'Rp100.000',
        default => '200',
    };

    $voucherImage = match ($voucher) {
        '20' => 'voucher-promo-20.webp',
        '30' => 'voucher-promo-30.webp',
        '100' => 'voucher-promo-100rb.webp',
        default => 'voucher-promo-20.webp',
    };

    $voucherNominal = match ($voucher) {
        '20' => '20%',
        '30' => '30%',
        '100' => 'Rp100rb',
        default => 'Rp100rb',
    };
@endphp

<div class="hero-banner">
  <img src="{{ url('assets') }}/home/banner-promo-hompimplay.webp" alt="Banner Promo" />
  <div class="hero-overlay"></div>

  <div class="hero-content">
    <div class="hero-title">Promo Spesial HomPim Play</div>
    <div class="hero-sub">Dapatkan diskon spesial {{ $voucherBanner }} khusus untuk anda</div>
  </div>
</div>



<div class="body-wrap">

    <div class="validated-box" id="validatedCard" style="margin-bottom: 10px;">
        <div class="v-check">
            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <div class="v-title">Tiket Dikonfirmasi</div>
        <div class="v-sub" id="todayDate"></div>
        <div class="v-detail">
            <div class="v-detail-row"><span>Tunjukkan voucher ini di kasir Hompim Play</span></div>
        </div>
    </div>

    <div class="poster-wrap">
        <div class="swiper myPosterSwiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <img src="{{ url('assets') }}/home/{{ $voucherImage }}" loading="lazy" alt="Promo Voucher {{ $voucherNominal }}">
                </div>
            </div>
            <!-- pagination dots -->
            <div class="swiper-pagination"></div>
        </div>
    </div>
    <div class="cashier-note">
        <div class="cashier-note-title">Catatan :</div>
        Swipe tombol <strong>Validasi Voucher</strong> saat melakukan transaksi di <strong>HomPim Play </strong>, 
        lalu tunjukkan voucher kepada kasir untuk mendapatkan potongan harga tiket sebesar <strong>{{ $voucherBanner }}</strong>.
    </div>

    <div class="section-card" id="formCard">
        <div class="swipe-outer" id="swipeWrap">
            <div class="swipe-label" id="swipeLabel">GESER DI KASIR UNTUK KONFIRMASI</div>
            <div class="swipe-thumb" id="swipeThumb">
                <svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    const swiper = new Swiper('.myPosterSwiper', {
    loop: true,
    
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },

    autoplay: {
        delay: 3000,
        disableOnInteraction: false,
    },

    speed: 500,
    });
</script>

<script>
  const today = new Date();

  const options = {
      weekday: 'long',
      day: 'numeric',
      month: 'long',
      year: 'numeric'
  };

  const formattedDate = today.toLocaleDateString('id-ID', options);

  document.getElementById('todayDate').textContent = `Tanggal penukaran voucher: ${formattedDate}`;
</script>

<script>
const SCRIPT_URL = "https://script.google.com/macros/s/AKfycbzxRGD16kRSM9gLPzonHlm6xQA-NuQYdgG3grEVE7mumS4MQNvxGnNUl0Xr8-I5SPo/exec";

// =========================
// AMBIL DATA DARI URL
// =========================
const params = new URLSearchParams(window.location.search);

const nama = params.get("nama") || "";
const no_hp = params.get("no_hp") || "";
const voucher = params.get("voucher") || "";

// =========================
// ANTI DOUBLE SUBMIT
// =========================
let isSubmitted = false;

// =========================
// FORMAT TANGGAL
// =========================
function formatTanggal(dateString) {

    const t = new Date(dateString);

    return t.toLocaleDateString("id-ID", {
        day: "numeric",
        month: "long",
        year: "numeric"
    });

}

// =========================
// CEK APAKAH SUDAH SWIPE
// =========================
function checkVoucher(){

    if(!no_hp) return;

    const formData = new URLSearchParams();

    formData.append("action","check");
    formData.append("no_hp",no_hp);

    fetch(SCRIPT_URL,{
        method:"POST",
        body:formData
    })
    .then(r=>r.json())
    .then(res=>{

        if(res.used){

            document.getElementById("formCard").style.display="none";
            document.getElementById("validatedCard").style.display="block";

            if(res.timestamp){

                document.getElementById("todayDate").innerHTML =
                    "Voucher hanya berlaku pada<br>" +
                    formatTanggal(res.timestamp);

            }

            isSubmitted = true;

        }

    })
    .catch(err=>{

        console.error(err);

    });

}

// Jalankan saat halaman dibuka
checkVoucher();

// =========================
// TIMESTAMP
// =========================
function getTimestamp() {
    return new Date().toISOString();
}

// =========================
// SIMPAN KE GOOGLE SHEET
// =========================
function sendToSheet(data){

    if(isSubmitted) return;

    isSubmitted = true;

    const formData = new URLSearchParams();

    formData.append("action","save");
    formData.append("nama",data.nama);
    formData.append("no_hp",data.no_hp);
    formData.append("voucher",data.voucher);
    formData.append("timestamp",data.timestamp);

    fetch(SCRIPT_URL,{
        method:"POST",
        body:formData
    })
    .then(r=>r.json())
    .then(res=>{

        if(res.success){

            document.getElementById("formCard").style.display="none";
            document.getElementById("validatedCard").style.display="block";

            if(res.timestamp){

                document.getElementById("todayDate").innerHTML =
                    "Dikonfirmasi pada<br>" +
                    formatTanggal(res.timestamp);

            }

            swipeThumb.style.pointerEvents = "none";

        }else{

            alert(res.message);

            isSubmitted = false;

            swipeThumb.style.left = "5px";
            swipeLabel.style.opacity = "1";

        }

    })
    .catch(err=>{

        console.error(err);

        isSubmitted = false;

        swipeThumb.style.left = "5px";
        swipeLabel.style.opacity = "1";

    });

}

// =========================
// SWIPE BERHASIL
// =========================
function triggerValidated(){

    sendToSheet({

        nama,
        no_hp,
        voucher,
        timestamp:getTimestamp()

    });

}

// =========================
// SWIPE
// =========================
const swipeWrap = document.getElementById("swipeWrap");
const swipeThumb = document.getElementById("swipeThumb");
const swipeLabel = document.getElementById("swipeLabel");

let swiping = false;
let startX = 0;
let currentX = 0;
let maxSlide = 0;

function getX(e){

    return e.touches ? e.touches[0].clientX : e.clientX;

}

swipeThumb.addEventListener("mousedown",startSwipe);
swipeThumb.addEventListener("touchstart",startSwipe,{passive:true});

function startSwipe(e){

    if(isSubmitted) return;

    swiping = true;

    startX = getX(e);

    maxSlide = swipeWrap.offsetWidth - swipeThumb.offsetWidth - 10;

    swipeThumb.style.transition = "none";

    swipeLabel.style.opacity = ".3";

    document.addEventListener("mousemove",onSwipe);
    document.addEventListener("touchmove",onSwipe,{passive:true});
    document.addEventListener("mouseup",endSwipe);
    document.addEventListener("touchend",endSwipe);

}

function onSwipe(e){

    if(!swiping) return;

    const dx = Math.max(
        0,
        Math.min(getX(e)-startX,maxSlide)
    );

    currentX = dx;

    swipeThumb.style.left = (5+dx)+"px";

}

function endSwipe(){

    if(!swiping) return;

    swiping = false;

    document.removeEventListener("mousemove",onSwipe);
    document.removeEventListener("touchmove",onSwipe);
    document.removeEventListener("mouseup",endSwipe);
    document.removeEventListener("touchend",endSwipe);

    if(currentX >= maxSlide*0.85){

        swipeThumb.style.transition = "left .2s";

        swipeThumb.style.left = (5+maxSlide)+"px";

        setTimeout(triggerValidated,200);

    }else{

        swipeThumb.style.transition = "left .3s";

        swipeThumb.style.left = "5px";

        swipeLabel.style.opacity = "1";

    }

    currentX = 0;

}
</script>

</body>
</html>