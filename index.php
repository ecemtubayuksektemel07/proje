<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>STYLEBOX | Kişiye Özel Kıyafet</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
  margin:0;
  font-family:Arial, sans-serif;
  background:#fafafa;
  color:#222;
}
a{text-decoration:none;color:inherit}
header{background:#fff;border-bottom:1px solid #eee}
.nav{
  max-width:1100px;
  margin:auto;
  padding:20px;
  display:flex;
  justify-content:space-between;
  align-items:center;
}
.nav ul{list-style:none;display:flex;gap:25px}

/* === SLIDER === */
.slider{
  position:relative;
  width:100%;
  height:520px;
  overflow:hidden;
}
.slide{
  position:absolute;
  width:100%;
  height:100%;
  opacity:0;
  transition:opacity 1s ease;
}
.slide.active{opacity:1}
.slide img{
  width:100%;
  height:100%;
  object-fit:cover;
}
.slider-banner{
  position:absolute;
  inset:0;
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  background:rgba(245,242,236,0.55);
  font-size:42px;
  letter-spacing:6px;
  font-weight:300;
}
.slider-banner span{
  margin-top:10px;
  font-size:14px;
  letter-spacing:2px;
  color:#555;
}

/* NEDEN STYLEBOX */
.why{
  max-width:1100px;
  margin:100px auto;
  padding:0 20px;
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:40px;
}
.why div{
  background:#fff;
  border:1px solid #eee;
  padding:30px;
}

/* === NASIL ÇALIŞIR GÖRSEL ALANI (YENİ) === */
.how-images{
  max-width:1100px;
  margin:120px auto 80px;
  padding:0 20px;
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:30px;
}

.how-box{
  position:relative;
  height:320px;
  overflow:hidden;
}

.how-box img{
  width:100%;
  height:100%;
  object-fit:cover;
  transition:transform .6s ease;
}

.how-overlay{
  position:absolute;
  inset:0;
  background:rgba(245,242,236,0.85);
  display:flex;
  align-items:center;
  justify-content:center;
  text-align:center;
  font-size:18px;
  letter-spacing:2px;
  opacity:0;
  transition:.5s ease;
}

.how-box:hover img{
  transform:scale(1.1);
}
.how-box:hover .how-overlay{
  opacity:1;
}

/* NASIL ÇALIŞIR */
.process{
  max-width:900px;
  margin:80px auto;
  text-align:center;
}
.process-steps{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:30px;
}

/* VİZYON */
.vision{
  max-width:800px;
  margin:120px auto;
  text-align:center;
  color:#555;
  font-style:italic;
}

/* FOOTER */
footer{
  background:#f1f1f1;
  padding:60px 20px;
  margin-top:100px;
}
.footer-inner{
  max-width:1100px;
  margin:auto;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
  gap:30px;
}
</style>
</head>

<body>

<header>
<div class="nav">
<strong>STYLEBOX</strong>
<ul>
<li><a href="index.php">Ana Sayfa</a></li>
<li><a href="icerikler.php?icerik=hakkimizda">Hakkımızda</a></li>
<li><a href="icerikler.php?icerik=koleksiyon">Koleksiyon</a></li>
<li><a href="icerikler.php?icerik=tasarim">Kıyafetini Tasarla</a></li>
<li><a href="icerikler.php?icerik=iletisim">İletişim</a></li>
</ul>
</div>
</header>

<!-- SLIDER -->
<div class="slider">
  <div class="slide active"><img src="butik/defile3.jpg"></div>
  <div class="slide"><img src="butik/m6.jpg"></div>
  <div class="slide"><img src="butik/MODEL2.jpg"></div>

  <div class="slider-banner">
    STYLEBOX
    <span>KİŞİYE ÖZEL ATELIER</span>
  </div>
</div>

<!-- NEDEN STYLEBOX -->
<div class="why">
  <div><h3>Kişiye Özel Dikim</h3></div>
  <div><h3>El İşçiliği</h3></div>
  <div><h3>Zamansız Tasarım</h3></div>
</div>

<!-- === NASIL ÇALIŞIR GÖRSELLER (EKLENEN YER) === -->
<div class="how-images">
  <div class="how-box">
     <img src="butik/defile2.jpg">
    <div class="how-overlay">Ölçü & Analiz</div>
  </div>

  <div class="how-box">
    <img src="butik/canta1.jpg">
    <div class="how-overlay">Tasarım Süreci</div>
  </div>

  <div class="how-box">
    <img src="butik/reyon2.jpg">
    <div class="how-overlay">Kişiye Özel Üretim</div>
  </div>
</div>

<!-- NASIL ÇALIŞIR -->
<div class="process">
  <h2>Nasıl Çalışır?</h2>
  <div class="process-steps">
    <div>Ölçü & İhtiyaç Analizi</div>
    <div>Tasarım & Onay Süreci</div>
    <div>Kişiye Özel Üretim</div>
  </div>
</div>

<div class="vision">
“STYLEBOX koleksiyonları satış amacıyla değil,
tasarım vizyonunu yansıtmak için hazırlanır.”
</div>

<footer>
<div class="footer-inner">
  <div>
    <h3>STYLEBOX</h3>
    <p>Kişiye özel modern terzilik.</p>
  </div>
  <div>
<h4>İletişim</h4>
<p>E-posta: support@stylebox.com</p>
<p>Telefon: +90 123 456 78 90</p>
<p>Instagram: @stylebox</p>

  </div>
</div>
</footer>

<script>
let slides=document.querySelectorAll(".slide");
let index=0;
setInterval(()=>{
  slides[index].classList.remove("active");
  index=(index+1)%slides.length;
  slides[index].classList.add("active");
},4000);
</script>

</body>
</html>
