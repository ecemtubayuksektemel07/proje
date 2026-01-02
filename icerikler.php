<?php
$icerik = $_GET["icerik"] ?? "";
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>STYLEBOX | İçerik</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{margin:0;font-family:Arial;background:#fafafa;color:#222}
a{text-decoration:none;color:inherit}
header{background:#fff;border-bottom:1px solid #eee}
.nav{
  max-width:1100px;
  margin:auto;
  padding:20px;
  display:flex;
  justify-content:space-between;
}
.nav ul{list-style:none;display:flex;gap:25px}

.content{
  max-width:1000px;
  margin:80px auto;
  background:#fff;
  padding:40px;
  border:1px solid #eee;
}

/* HAKKIMIZDA */
.about-wrap{
  display:grid;
  grid-template-columns:1fr 1.3fr;
  gap:40px;
  align-items:center;
}
.about-wrap img{
  width:100%;
  height:420px;
  object-fit:cover;
}

/* KOLEKSİYON */
.grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:30px;
}
.grid img{
  width:100%;
  height:380px;
  object-fit:cover;
}

/* FORM */
label{display:block;margin-top:20px;font-weight:bold}
select,textarea{
  width:100%;
  padding:12px;
  margin-top:8px;
  border:1px solid #ccc;
}

.form-btn{
  margin-top:30px;
  padding:14px 36px;
  background:#222;
  color:#fff;
  border:none;
  cursor:pointer;
}

.success{
  margin-top:30px;
  padding:15px;
  background:#f5f2ec;
  border:1px solid #ddd;
  display:none;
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

<div class="content">

<?php if($icerik=="hakkimizda"){ ?>

<h1>Hakkımızda</h1>

<div class="about-wrap">
  <img src="butik/h2.jpg">
  <div>
    <p>STYLEBOX, kişiye özel tasarım anlayışını merkeze alan modern bir butik markasıdır.</p>
    <p>Glamour Boutique estetik çizgisinden ilham alır.</p>
    <p>Her tasarım bireye özel üretilir.</p>
    <p>Zamansız şıklık temel ilkemizdir.</p>
  </div>
</div>

<?php } elseif($icerik=="koleksiyon"){ ?>

<h1>Defile Koleksiyonu</h1>
<p>Satış amaçlı değil, tasarım ilhamı sunar.</p>

<div class="grid">
  <img src="butik/defile.jpg">
  <img src="butik/defile7.jpg">
  <img src="butik/m6.jpg">
  <img src="butik/defile3.jpg">
  <img src="butik/m5.jpg">
  <img src="butik/wintr2.jpg">
</div>

<?php } elseif($icerik=="tasarim"){ ?>

<h1>Kıyafetini Tasarla</h1>
<p>Aşağıdaki soruları doldurarak tasarım sürecini başlatabilirsin.</p>

<form onsubmit="return siparisGonder();">

<label>Kıyafet Türü</label>
<select required>
<option>Elbise</option>
<option>Ceket</option>
<option>Takım</option>
<option>Bluz</option>
</select>

<label>Kumaş Tercihi</label>
<select required>
<option>İpek</option>
<option>Keten</option>
<option>Yün</option>
<option>Saten</option>
</select>

<label>Renk Tercihi</label>
<select required>
<option>Krem</option>
<option>Gri</option>
<option>Siyah</option>
<option>Özel</option>
</select>

<label>Beden</label>
<select required>
<option>XS</option>
<option>S</option>
<option>M</option>
<option>L</option>
<option>Özel Ölçü</option>
</select>

<label>Ek Notlar</label>
<textarea placeholder="Kesim, boy, özel detaylar..."></textarea>

<button class="form-btn" type="submit">Gönder</button>

<div class="success" id="successMsg">
✔ Siparişiniz başarıyla oluşturuldu. En kısa sürede sizinle iletişime geçeceğiz.
</div>

</form>

<?php } elseif($icerik=="iletisim"){ ?>

<h1>İletişim</h1>
<p>E-posta: support@stylebox.com</p>
<p>Telefon: +90 123 456 78 90</p>
<p>Instagram: @stylebox</p>

<?php } ?>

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
function siparisGonder(){
  document.getElementById("successMsg").style.display="block";
  return false;
}
</script>

</body>
</html>
