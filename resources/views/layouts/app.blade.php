<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sewa Baju Adat</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&family=Lato:wght@400;700&display=swap" rel="stylesheet">
<style>
:root{--datu:#1f4d36;--bata:#9c3f27;--emas:#b8924a;--cream:#f5ead3;--gading:#fffaf0;
--kawung:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' fill='none' stroke='%23b8924a' stroke-width='1.2'%3E%3Cellipse cx='12' cy='12' rx='15' ry='7' transform='rotate(45 12 12)'/%3E%3Cellipse cx='36' cy='12' rx='15' ry='7' transform='rotate(-45 36 12)'/%3E%3Cellipse cx='12' cy='36' rx='15' ry='7' transform='rotate(-45 12 36)'/%3E%3Cellipse cx='36' cy='36' rx='15' ry='7' transform='rotate(45 36 36)'/%3E%3Ccircle cx='24' cy='24' r='2'/%3E%3C/svg%3E")}
*{box-sizing:border-box}
body{margin:0;font-family:Lato,sans-serif;color:#33251b;background:linear-gradient(rgba(245,234,211,.92),rgba(245,234,211,.92)),var(--kawung) var(--cream)}
h1,h2{font-family:'Cormorant Garamond',serif;color:var(--datu);margin:0 0 10px}
h1{font-size:2.4rem}
.sutra{height:48px;background:var(--kawung) var(--datu);border-bottom:4px double var(--emas)}
header{background:var(--gading);padding:14px 24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;border-bottom:1px solid var(--emas)}
main{max-width:1000px;margin:0 auto;padding:36px 20px;text-align:center}
input{width:100%;padding:12px;margin-bottom:14px;border:1px solid var(--emas);border-radius:4px;background:#fff;font:inherit}
button{background:var(--bata);color:var(--gading);border:0;padding:12px 26px;border-radius:4px;font:inherit;font-weight:700;cursor:pointer}
input:focus,button:focus-visible{outline:3px solid var(--datu)}
.kotak{max-width:400px;margin:30px auto;background:var(--gading);padding:36px;border:1px solid var(--emas);outline:1px solid var(--emas);outline-offset:6px}
.kotak button{width:100%}
.katalog{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:24px;margin-top:24px}
.baju{background:var(--gading);border:1px solid var(--emas);padding:0 20px 20px;border-radius:120px 120px 6px 6px;overflow:hidden}
.baju::before{content:"";display:block;height:90px;margin:0 -20px 16px;background:var(--kawung) var(--bata)}
.baju:nth-child(even)::before{background-color:var(--datu)}
.harga{font-size:1.25rem;font-weight:700;color:var(--bata)}
</style>
</head>
<body>
<div class="sutra"></div>
@yield('isi')
</body>
</html>
