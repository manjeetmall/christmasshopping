<?php include 'includes/header.php'; ?>
<?php if (isset($_GET['status'])): ?>
<div class="flash <?= $_GET['status']==='ok'?'ok':'err' ?>"><?= $_GET['status']==='ok' ? '✅ Thank you! Your message/order request was received. We will email you within 1–2 business days.' : '⚠️ Something went wrong. Please check your details and try again.' ?></div>
<?php endif; ?>

<section id="home" class="hero">
  <div class="slides" id="slides">
    <div class="slide active s1"><div class="wrap sc"><span class="tag">Holiday Season 2026</span><h1>Make This Christmas <em>Magical</em></h1><p>Trees, lights, ornaments and gifts delivered across the USA.</p><a class="btn" href="#products">Shop Now</a></div></div>
    <div class="slide s2"><div class="wrap sc"><span class="tag">Lights &amp; Decor</span><h1>Light Up Every <em>Corner</em></h1><p>Warm LED lights and handcrafted décor for indoors and outdoors.</p><a class="btn" href="#products">Explore Decor</a></div></div>
    <div class="slide s3"><div class="wrap sc"><span class="tag">Gift Ideas</span><h1>Gifts They’ll <em>Remember</em></h1><p>Thoughtful presents for everyone on your list.</p><a class="btn" href="#products">Find Gifts</a></div></div>
    <button class="arr l" id="prev">‹</button><button class="arr r" id="next">›</button>
    <div class="dots" id="dots"></div>
  </div>
</section>

<section class="perks wrap">
  <div><span>🚚</span><h4>Free US Shipping</h4><p>On orders over $75</p></div>
  <div><span>↩️</span><h4>30-Day Returns</h4><p>Simple, clear policy</p></div>
  <div><span>🔒</span><h4>Secure Checkout</h4><p>Your data stays private</p></div>
  <div><span>💬</span><h4>Email Support</h4><p>Replies in 1–2 business days</p></div>
</section>

<section class="cats wrap">
  <h2 class="sec-t">Shop by <em>Category</em></h2>
  <div class="cat-row">
    <a href="#products" data-filter="Decor">🎄 Decor</a><a href="#products" data-filter="Lighting">💡 Lighting</a>
    <a href="#products" data-filter="Ornaments">🔮 Ornaments</a><a href="#products" data-filter="Gifts">🎁 Gifts</a>
    <a href="#products" data-filter="Home">🕯️ Home</a><a href="#products" data-filter="Wrapping">🎀 Wrapping</a>
  </div>
</section>

<section id="products" class="sec">
  <div class="wrap">
    <h2 class="sec-t">Shop &amp; <em>Pricing</em></h2>
    <p class="sec-s">All prices are listed in US dollars (USD). Shipping and applicable sales tax are calculated before you confirm your order.</p>
    <div class="filters" id="filters">
      <button class="on" data-f="All">All</button><button data-f="Decor">Decor</button><button data-f="Lighting">Lighting</button><button data-f="Ornaments">Ornaments</button><button data-f="Gifts">Gifts</button><button data-f="Home">Home</button><button data-f="Wrapping">Wrapping</button>
    </div>
    <div class="grid" id="grid">
      <?php foreach ($products as $p): ?>
      <article class="card" data-cat="<?= $p['cat'] ?>">
        <div class="img"><span class="em"><?= $p['emoji'] ?></span><img src="images/<?= $p['img'] ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy" onerror="this.style.display='none'"><i class="cat-tag"><?= $p['cat'] ?></i></div>
        <div class="info"><h3><?= htmlspecialchars($p['name']) ?></h3><p><?= htmlspecialchars($p['desc']) ?></p>
          <div class="buy"><b class="price"><?= money($p['price']) ?></b><button class="btn sm add" data-id="<?= $p['id'] ?>">Add to Cart</button></div></div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="about" class="sec alt">
  <div class="wrap about">
    <div class="ab-img"><span>🎅</span><small>Spreading holiday cheer</small></div>
    <div>
      <h2 class="sec-t left">About <em>ChristmasShopping</em></h2>
      <p>ChristmasShopping.com is an online store serving customers across the United States. We curate Christmas trees, lighting, ornaments, wrapping and gift ideas so families can prepare for the holidays in one convenient place.</p>
      <p>We believe in honest pricing, accurate product descriptions and clear policies. The price you see is in US dollars, and our shipping, return and privacy terms are published on this website for you to read before you buy.</p>
      <ul class="ticks"><li>Clear product descriptions and transparent USD pricing</li><li>Straightforward 30-day return policy</li><li>Responsive email customer support</li><li>Business details displayed openly in the footer</li></ul>
      <div class="stats"><div><b>12+</b><span>Festive products</span></div><div><b>50</b><span>States served</span></div><div><b>30</b><span>Day returns</span></div></div>
    </div>
  </div>
</section>

<section class="sec">
  <div class="wrap">
    <h2 class="sec-t">How It <em>Works</em></h2>
    <div class="steps">
      <div><b>1</b><h4>Choose</h4><p>Browse our collection and add your favorites to the cart.</p></div>
      <div><b>2</b><h4>Confirm</h4><p>Enter your delivery details. You receive the final total by email.</p></div>
      <div><b>3</b><h4>Receive</h4><p>Orders are processed in 1–2 business days and shipped within the USA.</p></div>
      <div><b>4</b><h4>Enjoy</h4><p>Not happy? Return eligible items within 30 days.</p></div>
    </div>
  </div>
</section>

<section id="faq" class="sec alt">
  <div class="wrap narrow">
    <h2 class="sec-t">Frequently Asked <em>Questions</em></h2>
    <div class="faq">
      <?php
      $faqs = [
       ['Where do you ship?','We currently ship to addresses within the United States, including all 50 states. We do not ship internationally at this time.'],
       ['How long does delivery take?','Orders are processed within 1–2 business days. Standard delivery within the contiguous US typically takes 5–10 business days after dispatch. Delivery times are estimates and may be affected by carriers or weather.'],
       ['How much is shipping?','Shipping is free on orders over $75. For orders under $75, the shipping cost is shown to you before you confirm your order.'],
       ['What currency are prices in?','All prices are shown in US dollars (USD).'],
       ['What is your return policy?','You may request a return within 30 days of delivery for unused items in original packaging. See our Refund Policy page for full details.'],
       ['How do I track my order?','Once your order ships, we email you a confirmation with tracking information where available.'],
       ['My item arrived damaged. What should I do?','Please email us within 7 days of delivery with your order number and clear photos. We will send a replacement or issue a refund.'],
       ['How can I contact you?','Use the contact form below or email '.$site['email'].'. We reply within 1–2 business days.'],
       ['How is my personal data used?','We only use your information to process orders and respond to you. Read our Privacy Policy for complete information.'],
      ];
      foreach ($faqs as $f): ?>
      <div class="q"><button><?= $f[0] ?><i>+</i></button><div class="a"><p><?= htmlspecialchars($f[1]) ?></p></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="contact" class="sec">
  <div class="wrap cgrid">
    <div>
      <h2 class="sec-t left">Get in <em>Touch</em></h2>
      <p>Questions about an order, a product or our policies? Send us a message and our team will reply by email.</p>
      <div class="cbox"><b>📧 Email</b><a href="mailto:<?= $site['email'] ?>"><?= $site['email'] ?></a></div>
      <div class="cbox"><b>📍 Address</b><span><?= htmlspecialchars($site['address'][0]) ?><br><?= htmlspecialchars($site['address'][1].', '.$site['address'][2].' '.$site['address'][3]) ?><br><?= htmlspecialchars($site['address'][4]) ?></span></div>
      <div class="cbox"><b>🕘 Response Time</b><span>Within 1–2 business days</span></div>
    </div>
    <form class="cform" method="post" action="send.php">
      <input type="hidden" name="type" value="contact">
      <input name="name" placeholder="Your name" required>
      <input type="email" name="email" placeholder="Your email" required>
      <textarea name="message" rows="5" placeholder="How can we help?" required></textarea>
      <button class="btn full">Send Message</button>
    </form>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
