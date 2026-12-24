<?php
// Personalize these details if you want to change the greeting.
$siteTitle = "A Christmas Greeting";
$senderName = "Rhadz Dwight A. Bejar";
$brandName = "PrimeShot Photography";
$companyName = "DwighTech IT Co.";
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#101a36">
  <meta name="description" content="A personal Christmas greeting from Rhadz Dwight A. Bejar. Share a message and a Christmas memory.">
  <title><?= htmlspecialchars($siteTitle, ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($senderName, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{--navy:#101a36;--navy2:#172447;--gold:#e7ce91;--cream:#fff8e9;--muted:#c8c9d2;--glass:rgba(255,255,255,.085);--line:rgba(255,255,255,.17)}
    *{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;background:var(--navy);color:var(--cream);font-family:"DM Sans",sans-serif;overflow-x:hidden}
    body:before{content:"";position:fixed;inset:0;z-index:-2;background:radial-gradient(ellipse at 76% 20%,rgba(201,165,91,.22),transparent 34%),radial-gradient(ellipse at 8% 75%,rgba(75,105,166,.25),transparent 38%),linear-gradient(135deg,#0c1530,#1a274a 58%,#111a35)}
    a{color:inherit;text-decoration:none}.site-nav{height:76px;padding:0 6vw;display:flex;align-items:center;justify-content:space-between;position:absolute;top:0;width:100%;z-index:5;color:#f6f0df;font-size:.92rem;letter-spacing:.02em}.site-nav .brand{font-weight:500}.site-nav .right{opacity:.86}
    .hero{min-height:100svh;padding:120px 7vw 72px;display:grid;grid-template-columns:1.05fr .95fr;align-items:center;gap:4vw;position:relative;isolation:isolate}
    .eyebrow{color:var(--gold);text-transform:uppercase;letter-spacing:.24em;font-size:.72rem;font-weight:600;margin-bottom:18px}
    h1{font-family:"Playfair Display",serif;font-weight:500;font-size:clamp(4rem,8vw,8.2rem);line-height:.94;letter-spacing:-.055em;margin:0 0 24px;max-width:760px}
    .verse{font-size:.88rem;line-height:1.6;letter-spacing:.035em;text-transform:uppercase;color:#f3eddf;max-width:490px}
    .verse strong{display:block;font-size:1.12rem;letter-spacing:0;margin-bottom:2px;color:white}
    .hero-actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:32px}
    .btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;border:1px solid var(--line);padding:13px 20px;border-radius:999px;font:600 .88rem "DM Sans";cursor:pointer;transition:.25s;background:rgba(255,255,255,.08);color:#fff}
    .btn.primary{background:linear-gradient(135deg,#f0dba9,#c8a96a);color:#17213b;border:0;box-shadow:0 10px 35px #0003}.btn:hover{transform:translateY(-3px);box-shadow:0 12px 30px #0004}
    .hero-visual{position:relative;min-height:540px;display:flex;align-items:center;justify-content:center}
    .glow{position:absolute;width:min(44vw,500px);aspect-ratio:1;border-radius:50%;background:radial-gradient(circle,rgba(232,204,136,.23),rgba(232,204,136,.04) 54%,transparent 70%);filter:blur(5px)}
    .photo-frame{position:relative;width:min(76%,430px);height:510px;padding:10px;border:1px solid rgba(255,255,255,.3);border-radius:28px;background:linear-gradient(145deg,rgba(255,255,255,.24),rgba(255,255,255,.04));box-shadow:0 35px 90px #0007;backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);overflow:hidden}
    .photo-frame img{width:100%;height:100%;object-fit:cover;border-radius:20px;position:absolute;inset:0;padding:10px;opacity:0;transition:opacity 1.2s ease,transform 7s ease;transform:scale(1.04)}
    .photo-frame img.active{opacity:1;transform:scale(1)}
    .photo-caption{position:absolute;bottom:26px;left:26px;right:26px;padding:16px 18px;border-radius:18px;background:rgba(13,23,48,.58);border:1px solid rgba(255,255,255,.2);backdrop-filter:blur(16px);font-size:.84rem;color:#fff}
    .photo-caption span{display:block;color:var(--gold);font-size:.68rem;letter-spacing:.18em;text-transform:uppercase;margin-bottom:5px}
    .floating-star{position:absolute;color:var(--gold);font-size:1.7rem;animation:twinkle 3s infinite ease-in-out}.s1{top:8%;right:12%}.s2{bottom:13%;left:4%;animation-delay:1.2s}.s3{top:30%;left:5%;font-size:1rem;animation-delay:.5s}
    @keyframes twinkle{0%,100%{opacity:.35;transform:scale(.8)}50%{opacity:1;transform:scale(1.2)}}
    .scroll-note{position:absolute;bottom:25px;left:7vw;color:#c6c9d5;font-size:.7rem;letter-spacing:.2em;text-transform:uppercase;display:flex;align-items:center;gap:12px}.scroll-note:before{content:"";height:1px;width:35px;background:var(--gold)}
    .section{padding:100px 7vw;position:relative}.section-head{text-align:center;max-width:680px;margin:0 auto 42px}.section-head .eyebrow{margin-bottom:12px}.section h2{font:500 clamp(2.5rem,5vw,4.5rem)/1.08 "Playfair Display";letter-spacing:-.035em;margin:0 0 14px}.section-head p{color:var(--muted);line-height:1.7;margin:0}
    .glass{background:var(--glass);border:1px solid var(--line);border-radius:26px;box-shadow:0 24px 70px #0003;backdrop-filter:blur(22px);-webkit-backdrop-filter:blur(22px)}
    .greeting-card{max-width:900px;margin:auto;padding:clamp(26px,5vw,54px);text-align:center;position:relative;overflow:hidden}.greeting-card:before{content:"✦";position:absolute;right:28px;top:16px;color:#e7ce9155;font-size:5rem}.greeting-card p{color:#e3e3e9;line-height:1.85;font-size:1.02rem;max-width:700px;margin:18px auto 0}.signature{color:var(--gold);margin-top:26px;font-family:"Playfair Display";font-size:1.4rem}
    .wall-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}.message-card{padding:23px;min-height:180px;display:flex;flex-direction:column;gap:12px}.message-card .quote{font:1.2rem/1.5 "Playfair Display";white-space:pre-wrap;overflow-wrap:anywhere}.message-card .from{margin-top:auto;color:var(--gold);font-size:.78rem;letter-spacing:.06em}.message-card img{width:100%;max-height:220px;object-fit:cover;border-radius:15px}.empty-state{grid-column:1/-1;text-align:center;padding:38px;color:var(--muted)}
    .form-wrap{max-width:780px;margin:auto;padding:clamp(22px,4vw,42px)}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}.field{display:flex;flex-direction:column;gap:8px}.field.full{grid-column:1/-1}.field label{font-size:.78rem;color:#e5d8b9;letter-spacing:.04em}.field input,.field textarea{width:100%;border:1px solid rgba(255,255,255,.18);border-radius:13px;padding:14px 15px;background:rgba(5,13,31,.38);color:#fff;font: .95rem "DM Sans";outline:none}.field input:focus,.field textarea:focus{border-color:var(--gold);box-shadow:0 0 0 3px #e7ce9120}.field textarea{min-height:130px;resize:vertical}.field input::placeholder,.field textarea::placeholder{color:#9da5b9}.hint{font-size:.72rem;color:#aeb5c7;line-height:1.5}.file-preview{display:none;max-width:180px;max-height:140px;object-fit:cover;border-radius:12px;margin-top:8px}.form-bottom{display:flex;align-items:center;justify-content:space-between;gap:14px;margin-top:20px;flex-wrap:wrap}.status{font-size:.82rem;color:var(--gold);min-height:20px}
    footer{padding:30px 7vw 40px;border-top:1px solid #ffffff18;display:flex;justify-content:space-between;gap:20px;flex-wrap:wrap;color:#aeb5c7;font-size:.76rem}.footer-brand{color:#f5eddb}
    .snow{position:fixed;top:-12px;color:#fff;opacity:.55;z-index:10;pointer-events:none;animation:fall linear infinite}@keyframes fall{to{transform:translate3d(35px,110vh,0) rotate(360deg)}}
    .toast{position:fixed;bottom:24px;left:50%;transform:translate(-50%,20px);opacity:0;pointer-events:none;background:rgba(15,27,54,.92);border:1px solid var(--line);padding:13px 20px;border-radius:99px;z-index:20;transition:.3s;box-shadow:0 10px 35px #0005;font-size:.85rem}.toast.show{opacity:1;transform:translate(-50%,0)}
    @media(max-width:850px){.hero{grid-template-columns:1fr;padding-top:130px;text-align:center}.hero-copy{display:flex;flex-direction:column;align-items:center}.hero-visual{min-height:480px}.photo-frame{height:440px;width:min(78%,390px)}.scroll-note{display:none}.wall-grid{grid-template-columns:repeat(2,1fr)}}
    @media(max-width:560px){.site-nav{padding:0 5vw;font-size:.75rem}.hero{padding:115px 6vw 45px;gap:15px}h1{font-size:clamp(3.4rem,17vw,5rem)}.verse{font-size:.76rem}.hero-visual{min-height:390px}.photo-frame{height:360px;width:82%}.section{padding:75px 6vw}.wall-grid{grid-template-columns:1fr}.form-grid{grid-template-columns:1fr}.field.full{grid-column:auto}.form-bottom{align-items:stretch}.form-bottom .btn{width:100%}footer{padding:25px 6vw;flex-direction:column}}
    @media(prefers-reduced-motion:reduce){*,*:before,*:after{scroll-behavior:auto!important;animation:none!important;transition:none!important}}
  </style>
</head>
<body>
  <nav class="site-nav">
    <a class="brand" href="#top"><?= htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8') ?></a>
    <span class="right"><?= htmlspecialchars($companyName, ENT_QUOTES, 'UTF-8') ?></span>
  </nav>

  <main>
    <section class="hero" id="top">
      <div class="hero-copy">
        <div class="eyebrow">A season of love · hope · gratitude</div>
        <h1>Merry<br>Christmas<span style="color:var(--gold)">!</span></h1>
        <div class="verse"><strong>LUKE 2:11</strong>“For unto you is born this day in the city of David a Savior, who is Christ the Lord.”</div>
        <div class="hero-actions">
          <a class="btn primary" href="#greeting">Read my greeting <span>↗</span></a>
          <a class="btn" href="#share">Send a message <span>✦</span></a>
        </div>
      </div>
      <div class="hero-visual">
        <div class="glow"></div><span class="floating-star s1">✦</span><span class="floating-star s2">✧</span><span class="floating-star s3">✦</span>
        <div class="photo-frame" aria-label="A collection of Christmas memories">
          <img class="active" src="assets/DSC_0545.webp" alt="A family Christmas memory">
          <img src="assets/DSC_0069.webp" alt="A family trip memory">
          <img src="assets/DSC_0763.webp" alt="A portrait outdoors">
          <img src="assets/Merry%20Christmas%21.webp" alt="Christmas greeting artwork">
          <div class="photo-caption"><span>Christmas memories</span><b>A little joy, a lot of gratitude.</b></div>
        </div>
      </div>
      <div class="scroll-note">Scroll to celebrate</div>
    </section>

    <section class="section" id="greeting">
      <div class="section-head"><div class="eyebrow">A message from the heart</div><h2>May your Christmas<br>be filled with light.</h2></div>
      <div class="greeting-card glass">
        <div style="color:var(--gold);font-size:1.5rem">✦ ✧ ✦</div>
        <p>As we celebrate this beautiful season, may our hearts be filled with love, peace, and gratitude. May the birth of Jesus remind us of the greatest gift of all — hope, kindness, and the joy of sharing our blessings with one another.</p>
        <p>To my family, friends, colleagues, and everyone who has been part of my journey, thank you for the memories, encouragement, and moments that made this year meaningful. May your homes be filled with laughter, your hearts with peace, and your days with countless blessings.</p>
        <p>Wishing everyone a meaningful Christmas and a blessed New Year. Keep spreading kindness, keep believing, and keep shining!</p>
        <div class="signature">With warmest wishes,<br><?= htmlspecialchars($senderName, ENT_QUOTES, 'UTF-8') ?></div>
      </div>
    </section>

    <section class="section" id="share">
      <div class="section-head"><div class="eyebrow">Let's make memories together</div><h2>Leave a little<br>Christmas joy.</h2><p>Send your greetings or share a favorite Christmas photo. Your message may appear on the community wall below.</p></div>
      <form class="form-wrap glass" id="messageForm" enctype="multipart/form-data">
        <div class="form-grid">
          <div class="field"><label for="name">YOUR NAME *</label><input id="name" name="name" maxlength="60" placeholder="How should we call you?" required></div>
          <div class="field"><label for="location">FROM (OPTIONAL)</label><input id="location" name="location" maxlength="80" placeholder="Your city or group"></div>
          <div class="field full"><label for="message">YOUR CHRISTMAS MESSAGE *</label><textarea id="message" name="message" maxlength="600" placeholder="Write a heartfelt Christmas greeting..." required></textarea><span class="hint">Up to 600 characters. Keep it kind and respectful.</span></div>
          <div class="field full"><label for="photo">SHARE A PHOTO (OPTIONAL)</label><input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp"><span class="hint">JPG, PNG, or WEBP · maximum 5 MB.</span><img class="file-preview" id="preview" alt="Selected photo preview"></div>
        </div>
        <div class="form-bottom"><span class="status" id="formStatus" role="status"></span><button class="btn primary" type="submit" id="submitBtn">Send my greeting <span>↗</span></button></div>
      </form>
    </section>

    <section class="section" id="wall">
      <div class="section-head"><div class="eyebrow">Shared with love</div><h2>The Christmas wall.</h2><p>Kind words and memories shared by everyone.</p></div>
      <div class="wall-grid" id="wallGrid"><div class="empty-state glass">Loading Christmas greetings…</div></div>
    </section>
  </main>

  <footer><span class="footer-brand"><?= htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8') ?></span><span>Made with love this Christmas · <?= date('Y') ?></span><span><?= htmlspecialchars($companyName, ENT_QUOTES, 'UTF-8') ?></span></footer>
  <div class="toast" id="toast">Your Christmas greeting has been shared. Thank you!</div>

  <script>
    // Gentle auto-advancing photo carousel.
    const slides=[...document.querySelectorAll('.photo-frame > img')];let slideIndex=0;
    setInterval(()=>{slides[slideIndex].classList.remove('active');slideIndex=(slideIndex+1)%slides.length;slides[slideIndex].classList.add('active')},4800);

    // Lightweight snowfall, with reduced-motion support.
    if(!window.matchMedia('(prefers-reduced-motion: reduce)').matches){
      for(let i=0;i<28;i++){const flake=document.createElement('div');flake.className='snow';flake.textContent=Math.random()>.5?'❄':'·';flake.style.left=Math.random()*100+'vw';flake.style.fontSize=(8+Math.random()*12)+'px';flake.style.animationDuration=(9+Math.random()*15)+'s';flake.style.animationDelay=(-Math.random()*20)+'s';document.body.appendChild(flake)}
    }

    const form=document.getElementById('messageForm'),statusEl=document.getElementById('formStatus'),submitBtn=document.getElementById('submitBtn'),photoInput=document.getElementById('photo'),preview=document.getElementById('preview'),wall=document.getElementById('wallGrid'),toast=document.getElementById('toast');
    photoInput.addEventListener('change',()=>{const file=photoInput.files[0];if(!file){preview.style.display='none';return}if(file.size>5*1024*1024){photoInput.value='';preview.style.display='none';statusEl.textContent='That photo is larger than 5 MB.';return}preview.src=URL.createObjectURL(file);preview.style.display='block';statusEl.textContent=''});
    function escapeHTML(value){return String(value??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}
    function renderMessages(items){
      if(!items.length){wall.innerHTML='<div class="empty-state glass">Be the first to share a Christmas greeting. Your message will brighten someone’s day. ✨</div>';return}
      wall.innerHTML=items.map(item=>`<article class="message-card glass">${item.photo?`<img src="${escapeHTML(item.photo)}" alt="Shared Christmas memory" loading="lazy">`:''}<div class="quote">“${escapeHTML(item.message)}”</div><div class="from">— ${escapeHTML(item.name)}${item.location?' · '+escapeHTML(item.location):''}</div></article>`).join('');
    }
    async function loadMessages(){try{const res=await fetch('api.php');const data=await res.json();if(data.ok)renderMessages(data.messages||[]);else throw new Error('Unable to load messages')}catch(e){wall.innerHTML='<div class="empty-state glass">The Christmas wall will appear once the site is connected to its PHP server.</div>'}}
    form.addEventListener('submit',async e=>{
      e.preventDefault();statusEl.textContent='Sending your greeting…';submitBtn.disabled=true;submitBtn.style.opacity='.65';
      try{
        const res=await fetch('api.php',{method:'POST',body:new FormData(form)});const data=await res.json();
        if(!res.ok||!data.ok)throw new Error(data.error||'Something went wrong. Please try again.');
        form.reset();preview.style.display='none';statusEl.textContent='';toast.classList.add('show');setTimeout(()=>toast.classList.remove('show'),3600);await loadMessages();document.getElementById('wall').scrollIntoView({behavior:'smooth'});
      }catch(err){statusEl.textContent=err.message||'Could not send your greeting. Please try again.'}
      finally{submitBtn.disabled=false;submitBtn.style.opacity='1'}
    });
    loadMessages();
  </script>
</body>
</html>
