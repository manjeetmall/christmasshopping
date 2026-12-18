<?php
// ====== SITE SETTINGS (sirf yahin change karo) ======
$site = [
  'name'    => 'ChristmasShopping',
  'domain'  => 'ChristmasShopping.com',
  'email'   => 'support@christmasshopping.com',
  'address' => ['1600 Amphitheatre Parkway', 'Mountain View', 'CA', '94043', 'USA'],
  'updated' => 'December 18, 2026',
];
$addr = $site['address'][0].', '.$site['address'][1].', '.$site['address'][2].' '.$site['address'][3].', '.$site['address'][4];

// ====== PRODUCTS (price USD). Image: images/ folder me same naam se daalo ======
$products = [
 ['id'=>1,'name'=>'Classic Christmas Tree 6ft','cat'=>'Decor','price'=>89.99,'img'=>'img4.jpg','emoji'=>'🎄','desc'=>'Full-body 6ft artificial tree with 1,200 tips and a sturdy metal stand.'],
 ['id'=>2,'name'=>'Warm White LED String Lights','cat'=>'Lighting','price'=>19.99,'img'=>'img5.png','emoji'=>'💡','desc'=>'100 energy-saving LED bulbs, 8 lighting modes, indoor and outdoor use.'],
 ['id'=>3,'name'=>'Glass Ornament Set (24 pcs)','cat'=>'Ornaments','price'=>24.99,'img'=>'img6.jpg','emoji'=>'🔮','desc'=>'Shatter-resistant red, gold and silver baubles in a reusable gift box.'],
 ['id'=>4,'name'=>'Plush Santa Claus 18in','cat'=>'Gifts','price'=>16.99,'img'=>'img7.jpg','emoji'=>'🎅','desc'=>'Super-soft Santa plush with embroidered details. Perfect stocking gift.'],
 ['id'=>5,'name'=>'Embroidered Christmas Stocking','cat'=>'Decor','price'=>12.99,'img'=>'img8.jpg','emoji'=>'🧦','desc'=>'Large 20in velvet stocking with white faux-fur cuff.'],
 ['id'=>6,'name'=>'Pine & Berry Holiday Wreath 24in','cat'=>'Decor','price'=>34.99,'img'=>'img9.jpg','emoji'=>'🌿','desc'=>'Handcrafted wreath with pinecones, red berries and a satin bow.'],
 ['id'=>7,'name'=>'Ceramic Gingerbread Village','cat'=>'Decor','price'=>42.99,'img'=>'img10.jpg','emoji'=>'🏠','desc'=>'Set of 5 hand-painted ceramic houses with warm LED glow.'],
 ['id'=>8,'name'=>'Holiday Cookie Baking Kit','cat'=>'Gifts','price'=>27.99,'img'=>'img11.jpg','emoji'=>'🍪','desc'=>'Cutters, icing tips, recipe cards and a festive apron for the whole family.'],
 ['id'=>9,'name'=>'Red Plaid Throw Blanket','cat'=>'Home','price'=>29.99,'img'=>'img12.png','emoji'=>'🧣','desc'=>'Cozy 50x60in fleece throw, machine washable.'],
 ['id'=>10,'name'=>'Snow Globe Music Box','cat'=>'Gifts','price'=>32.99,'img'=>'img13.png','emoji'=>'❄️','desc'=>'Glitter snow globe that plays a classic carol when wound.'],
 ['id'=>11,'name'=>'Gift Wrap Bundle (10 rolls)','cat'=>'Wrapping','price'=>18.99,'img'=>'img14.png','emoji'=>'🎁','desc'=>'Ten festive designs, ribbons and 30 gift tags included.'],
 ['id'=>12,'name'=>'Scented Candle Trio','cat'=>'Home','price'=>26.99,'img'=>'img15.png','emoji'=>'🕯️','desc'=>'Cinnamon, pine and vanilla soy candles, 40-hour burn each.'],
];
function money($n){ return '$'.number_format($n,2); }
