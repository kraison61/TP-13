<?php

/**
 * Create or refresh the tree-removal service (ตัดต้นไม้พร้อมขนทิ้ง).
 * SEO package: tree-removal-seo-update-cursor.md (13 ธ.ค. 2569)
 * Hero: processing-big-tree-cutting-02.webp
 */

use App\Models\Blog;
use App\Models\Faq;
use App\Models\Service;
use App\Models\ServicePrice;
use App\Models\ServiceScope;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$cdn = static function (string $path): string {
    return Storage::disk('s3')->url($path);
};

$heroPath = 'images/blogs/big-tree-cutting-price/processing-big-tree-cutting-02.webp';
$img = [
    'hero' => $cdn($heroPath),
    'before' => $cdn('images/blogs/big-tree-cutting-price/big-tree-01.webp'),
    'processing1' => $cdn('images/blogs/big-tree-cutting-price/processing-big-tree-cutting-01.webp'),
    'processing2' => $cdn($heroPath),
    'after' => $cdn('images/blogs/big-tree-cutting-price/after-root-removed.webp'),
];

// Shown as the intro paragraph under the H1 (hero) and reused as Service.description in JSON-LD.
$description = 'บริษัท ธีรพงษ์ เซอร์วิส จำกัด รับตัดต้นไม้พร้อมขนทิ้งในนนทบุรี กรุงเทพมหานคร และปริมณฑล ทำครบตั้งแต่โค่นหรือตัดทีละท่อน ขุดตอ ไปจนถึงเก็บกิ่งใบและขนออกนอกพื้นที่ในงานเดียว ราคาเริ่มต้น 2,000 บาทต่อต้น (รวมค่าขนทิ้ง) งานส่วนใหญ่เสร็จใน 1–3 วัน ส่งรูปต้นไม้ทาง LINE ได้ราคาประเมินเบื้องต้นฟรี ไม่ต้องรอช่างเข้าดูหน้างาน';

$metaTitle = 'รับจ้างตัดต้นไม้พร้อมขนทิ้ง ใกล้ฉัน นนทบุรี กทม. เริ่ม 2,000 บาท | ธีรพงษ์';
$metaDes = 'รับจ้างตัดต้นไม้ โค่น ขุดตอ ขนทิ้งจบในงานเดียว นนทบุรี กรุงเทพฯ และปริมณฑล ราคาเริ่ม 2,000 บาท/ต้น รวมค่าขนทิ้ง ส่งรูปทาง LINE ประเมินราคาฟรี';

$h1 = 'รับจ้างตัดต้นไม้พร้อมขนทิ้ง นนทบุรี กรุงเทพฯ ราคาชัดเจน โค่น ขุดตอ เก็บกวาดจบในงานเดียว';

$content = <<<HTML
<p class="text-muted">อัปเดตล่าสุด: 13 ธันวาคม 2569 · เขียนและตรวจราคาโดยทีมงาน บจก.ธีรพงษ์ เซอร์วิส</p>

<h2>รับตัดต้นไม้พร้อมขนทิ้ง ราคาเท่าไหร่ในปี 2569?</h2>
<p>ราคารับตัดต้นไม้พร้อมขนทิ้งของธีรพงษ์ เซอร์วิสอยู่ที่ 2,000–25,000 บาทต่อต้น ขึ้นกับความสูงของต้นไม้และวิธีตัด ทุกราคารวมค่าเก็บกวาดและขนทิ้งออกนอกพื้นที่แล้ว ตัวเลขด้านล่างเป็นราคาจากงานจริงที่ทีมงานรับในนนทบุรีและกรุงเทพฯ ณ เดือนธันวาคม 2569</p>

<div class="table-responsive"><table class="table table-hover">
<thead>
<tr><th>ขนาดต้นไม้ / ลักษณะงาน</th><th>วิธีตัด</th><th>ราคาต่อต้น (รวมขนทิ้ง)</th><th>ระยะเวลาโดยประมาณ</th></tr>
</thead>
<tbody>
<tr><td>ต้นเล็ก สูงไม่เกิน 6 ม. เข้าถึงง่าย</td><td>โค่น/ตัดจากพื้น</td><td>2,000–4,500 บาท</td><td>ครึ่งวัน</td></tr>
<tr><td>ต้นกลาง สูง 6–10 ม. มีที่ให้ล้ม</td><td>โค่นทั้งต้น</td><td>5,000–9,000 บาท</td><td>1 วัน</td></tr>
<tr><td>ต้นใหญ่ สูง 10–15 ม. ติดบ้าน หลังคา หรือสายไฟ</td><td>ปีนตัดทีละท่อน โรยเชือก</td><td>10,000–25,000 บาท</td><td>1–2 วัน</td></tr>
<tr><td>ต้นใหญ่มาก สูงเกิน 15 ม.</td><td>ประเมินหน้างาน</td><td>ประเมินหน้างาน</td><td>2–3 วัน</td></tr>
<tr><td>งานเสริม: ขุดตอ ถอนราก</td><td>ขุดมือ/รถขุด</td><td>+2,500–8,000 บาท/ตอ</td><td>+ครึ่งวัน–1 วัน</td></tr>
</tbody>
</table></div>

<p><small>ราคายังไม่รวม VAT 7% · ประเมินผ่านรูปทาง LINE ฟรี · สำรวจหน้างาน 1,500 บาท หักคืนเมื่อจ้างงาน · อัปเดตราคา ธันวาคม 2569</small></p>

<p>ดูรายละเอียดราคาแยกตามชนิดต้นไม้ได้ในบทความ <a href="/blogs/big-tree-cutting-price">ตัดต้นไม้ใหญ่ราคาเท่าไหร่ ตารางราคาปี 2569</a></p>

<h3>อะไรทำให้ราคาตัดต้นไม้แต่ละต้นต่างกัน?</h3>
<p>ราคาต่างกันเพราะ 5 ปัจจัยหลัก:</p>
<ol class="list-group">
  <li class="list-group-item"><strong>ความสูงและขนาดลำต้น</strong> ต้นยิ่งสูง ยิ่งต้องปีนและใช้อุปกรณ์มากขึ้น</li>
  <li class="list-group-item"><strong>มีที่ให้ล้มหรือไม่</strong> ถ้าโค่นทั้งต้นได้จะถูกกว่าการตัดทีละท่อนเกือบครึ่ง</li>
  <li class="list-group-item"><strong>สิ่งกีดขวางรอบต้น</strong> หลังคา รั้ว สายไฟ หรือบ้านข้างเคียง ทำให้ต้องโรยเชือกลงทีละท่อน</li>
  <li class="list-group-item"><strong>การเข้าถึงหน้างาน</strong> ซอยแคบ รถเข้าไม่ได้ ต้องลำเลียงกิ่งด้วยแรงคน</li>
  <li class="list-group-item"><strong>ปริมาณกิ่งใบที่ต้องขนทิ้ง</strong> ต้นทรงพุ่มใหญ่มีเศษไม้มาก ค่าขนทิ้งจึงสูงขึ้น</li>
</ol>

<h3>ใบเสนอราคาตัดต้นไม้ที่ดีต้องระบุอะไรบ้าง?</h3>
<p>ใบเสนอราคาที่ดีต้องระบุจำนวนต้น ความสูงโดยประมาณ วิธีตัด (โค่นหรือตัดทีละท่อน) ว่ารวมขุดตอหรือไม่ รวมค่าขนทิ้งหรือไม่ ระยะเวลาทำงาน และเงื่อนไขกรณีเกิดความเสียหาย ถ้าใบเสนอราคาเขียนแค่ “ตัดต้นไม้ 1 ต้น” โดยไม่มีรายละเอียด มักมีค่าใช้จ่ายเพิ่มตามมาภายหลัง</p>

<h2>รับตัดต้นไม้ นนทบุรี ราคาถูก จ้างอย่างไรให้ประหยัดแต่ไม่เสี่ยง?</h2>
<p>วิธีจ้างตัดต้นไม้ให้ได้ราคาถูกโดยไม่เสี่ยง คือรวมงานหลายต้นไว้ในรอบเดียว ตัดในจุดที่มีที่ให้ล้ม และเลือกช่างที่ระบุในใบเสนอราคาว่ารวมขนทิ้งแล้ว แทนการเลือกเจ้าที่ให้ราคาต่ำสุดแต่ไม่บอกเงื่อนไข</p>

<ul class="service-checklist">
  <li><i class="bi bi-check-circle-fill"></i><span><strong>รวมหลายต้นในงานเดียว</strong> ค่าเดินทางและค่าขนทิ้งเฉลี่ยต่อต้นจะลดลง</span></li>
  <li><i class="bi bi-check-circle-fill"></i><span><strong>รวมงานตัดหญ้าหรือเคลียร์พื้นที่ไปพร้อมกัน</strong> จ่ายค่ารถขนทิ้งรอบเดียว</span></li>
  <li><i class="bi bi-check-circle-fill"></i><span><strong>ส่งรูปให้ชัด</strong> ถ่ายเห็นทั้งต้น โคนต้น และสิ่งรอบข้าง จะได้ราคาที่แม่นตั้งแต่แรก</span></li>
  <li><i class="bi bi-check-circle-fill"></i><span><strong>ระวังราคาต่ำผิดปกติ</strong> ช่างที่ไม่มีอุปกรณ์เซฟตี้หรือไม่รวมขนทิ้ง อาจทิ้งกองกิ่งไว้หน้าบ้าน หรือทำหลังคาและรั้วเสียหายโดยไม่รับผิดชอบ</span></li>
</ul>

<h2>บริการรับจ้างตัดต้นไม้ของเราครอบคลุมอะไรบ้าง?</h2>
<p>ทีมธีรพงษ์ เซอร์วิสรับงานตัดต้นไม้ครบทุกขั้นตอนในทีมเดียว ไม่ต้องจ้างหลายเจ้า</p>

<h3>โค่นต้นไม้ทั้งต้น (พื้นที่โล่ง มีที่ให้ล้ม)</h3>
<p>เหมาะกับที่ดินเปล่าหรือสวนที่มีพื้นที่ให้ต้นไม้ล้มได้ปลอดภัย เป็นวิธีที่เร็วและประหยัดที่สุด ทีมงานกำหนดทิศล้มด้วยการบากโคนและดึงเชือก</p>

<h3>ตัดต้นไม้ทีละท่อน สำหรับต้นติดบ้าน หลังคา หรือสายไฟ</h3>
<p>ช่างปีนขึ้นตัดจากยอดลงมาทีละท่อน แล้วโรยเชือกหย่อนลงพื้นอย่างควบคุมได้ ใช้กับต้นไม้ใหญ่ที่ชิดตัวบ้าน รั้ว หรือสายไฟ ถ้าติดสายไฟฟ้าแรงสูง ทีมงานจะประสานการไฟฟ้าในพื้นที่ก่อนเริ่มงาน</p>

<figure>
  <img src="{$img['processing1']}" alt="ช่างปีนตัดต้นไม้ใหญ่ในตัวบ้านทีละท่อนจากยอดลงมา" width="1200" height="800" loading="lazy" decoding="async" class="img-responsive">
  <figcaption>ตัดจากยอดลงมาทีละท่อนเมื่อต้นไม้อยู่ในตัวบ้านและล้มทั้งต้นไม่ได้</figcaption>
</figure>

<h3>ขุดตอ ถอนราก</h3>
<p>ขุดตอออกเพื่อไม่ให้แตกหน่อใหม่ หรือรากดันพื้นและรั้วเสียหาย จำเป็นเมื่อจะใช้พื้นที่ก่อสร้าง ทำถนน หรือเทพื้นต่อ</p>

<h3>เก็บกิ่ง ใบ และขนทิ้งออกนอกพื้นที่</h3>
<p>เก็บกวาดกิ่ง ใบ ท่อนไม้ และขนขึ้นรถออกไปทิ้งนอกพื้นที่ทั้งหมด หน้างานสะอาดตั้งแต่วันที่ทำเสร็จ ไม่ทิ้งกองกิ่งไว้ให้เจ้าของบ้านจัดการเอง</p>

<h3>งานเสริม: รับจ้างตัดหญ้าและเคลียร์พื้นที่ไปพร้อมกัน</h3>
<p>ถ้ากำลังหาคนรับจ้างตัดหญ้าใกล้ฉันอยู่ด้วย สามารถรวมงานตัดหญ้า ถางพง และเคลียร์พื้นที่ไว้ในรอบเดียวกับงานตัดต้นไม้ได้ ดูบริการเต็มที่ <a href="/clearforest">รับเคลียร์พื้นที่ ถางป่า ตัดหญ้า</a> และถ้าต้องการแค่ลดทรงพุ่มโดยไม่โค่น ดูที่ <a href="/tree-trim">รับจ้างตัดแต่งต้นไม้</a></p>

<h2>ค่าขนทิ้งรวมในราคาแล้วหรือยัง และขนไปทิ้งที่ไหน?</h2>
<p>รวมแล้ว ราคาตัดต้นไม้ทุกแบบในตารางรวมค่าเก็บกวาดและขนทิ้งออกนอกพื้นที่ไว้ในราคาต่อต้น ทีมงานขนกิ่งใบและท่อนไม้ขึ้นรถบรรทุกไปยังจุดรับทิ้งเศษไม้ ไม่นำไปกองทิ้งในที่สาธารณะ</p>
<p>ถ้าลูกค้าต้องการเก็บท่อนไม้ไว้ใช้เอง เช่น ทำฟืนหรือเฟอร์นิเจอร์ แจ้งได้ตอนประเมินราคา ทีมงานจะหักส่วนต่างค่าขนทิ้งให้</p>

<h2>หาคนรับจ้างตัดต้นไม้ใกล้ฉัน ธีรพงษ์ไปถึงพื้นที่ไหนบ้าง?</h2>
<p>ทีมธีรพงษ์ เซอร์วิสมีฐานหลักอยู่ที่นนทบุรี รับงานตัดต้นไม้พร้อมขนทิ้งทั่วนนทบุรี กรุงเทพมหานคร และปริมณฑล ถ้าคุณค้นหาคนรับตัดต้นไม้พร้อมขนทิ้งใกล้ฉันในพื้นที่ด้านล่าง ส่งรูปและโลเคชันมาทาง LINE เพื่อเช็กคิวได้ทันที</p>

<div class="table-responsive"><table class="table table-hover">
<thead>
<tr><th>พื้นที่</th><th>อำเภอ / เขต</th><th>หมายเหตุ</th></tr>
</thead>
<tbody>
<tr><td><strong>รับจ้างตัดต้นไม้ นนทบุรี</strong> (ฐานหลัก)</td><td>เมืองนนทบุรี, บางกรวย, บางใหญ่, บางบัวทอง, ไทรน้อย, ปากเกร็ด</td><td>เข้าหน้างานได้เร็วที่สุด</td></tr>
<tr><td><strong>รับจ้างตัดต้นไม้ กรุงเทพมหานคร</strong></td><td>ทุกเขต</td><td>มีผลงานจริง เช่น ซ.นวมินทร์ 30</td></tr>
<tr><td>ปริมณฑล</td><td>ปทุมธานี, สมุทรปราการ, สมุทรสาคร, นครปฐม</td><td>ตามคิวงาน</td></tr>
<tr><td>จังหวัดอื่น</td><td>พิจารณาเป็นรายงาน</td><td>ส่งรายละเอียดมาประเมินก่อน</td></tr>
</tbody>
</table></div>

<h2>ขั้นตอนการทำงาน ตั้งแต่ส่งรูปจนเก็บกวาดเสร็จ</h2>
<ol class="list-group">
  <li class="list-group-item"><strong>ส่งรูปและโลเคชันทาง LINE</strong> ถ่ายให้เห็นทั้งต้น โคนต้น และสิ่งรอบข้าง</li>
  <li class="list-group-item"><strong>รับราคาประเมินเบื้องต้นฟรี</strong> ภายในวันเดียวกันในเวลาทำการ</li>
  <li class="list-group-item"><strong>นัดสำรวจหน้างาน</strong> (ถ้าจำเป็น) ค่าสำรวจ 1,500 บาท หักคืนเมื่อจ้างงาน</li>
  <li class="list-group-item"><strong>ยืนยันใบเสนอราคา</strong> ระบุวิธีตัด การขุดตอ และการขนทิ้งชัดเจน</li>
  <li class="list-group-item"><strong>เข้าทำงานตามนัด</strong> กั้นพื้นที่ ใส่อุปกรณ์เซฟตี้ ตัดตามวิธีที่ตกลง</li>
  <li class="list-group-item"><strong>เก็บกวาด ขนทิ้ง ส่งมอบงาน</strong> ตรวจความเรียบร้อยร่วมกับเจ้าของบ้านก่อนชำระเงิน</li>
</ol>

<h2>ผลงานจริง: ตัดต้นไม้ใหญ่ ขุดราก และขนทิ้ง ซ.นวมินทร์ 30 กรุงเทพฯ</h2>

<figure>
  <img src="{$img['before']}" alt="ต้นไม้ใหญ่ 2 ต้น รากดันกำแพงร้าว ก่อนตัด ซอยนวมินทร์ 30 กรุงเทพมหานคร" width="1200" height="800" loading="lazy" decoding="async" class="img-responsive">
  <figcaption>ก่อนเริ่มงาน: ต้นไม้ใหญ่ 2 ต้นที่รากดันกำแพงร้าว ซ.นวมินทร์ 30</figcaption>
</figure>

<p>ลูกค้าในซอยนวมินทร์ 30 มีต้นไม้ใหญ่ 2 ต้น สูงประมาณ 10–14 เมตร รากดันกำแพงจนแตกร้าว ทีมงานรื้อรั้วบางส่วนเพื่อเปิดทางเข้า ตัดต้นไม้ทีละท่อนเพราะติดตัวบ้าน ขุดรากที่ดันกำแพงออก แล้วเก็บกวาดและขนทิ้งทั้งหมด <strong>ใช้เวลา 2 วัน</strong></p>

<figure>
  <img src="{$img['processing2']}" alt="ช่างปีนตัดต้นไม้ทีละท่อนโรยเชือก ต้นไม้ติดบ้าน ซอยนวมินทร์ 30" width="1200" height="800" loading="lazy" decoding="async" class="img-responsive">
  <figcaption>ตัดทีละท่อนแล้วโรยเชือก ไม่ให้กิ่งกระแทกหลังคาหรือรั้ว</figcaption>
</figure>

<figure>
  <img src="{$img['after']}" alt="พื้นที่หลังตัดต้นไม้ ขุดราก และขนทิ้งเรียบร้อย ซอยนวมินทร์ 30" width="1200" height="800" loading="lazy" decoding="async" class="img-responsive">
  <figcaption>หลังขุดรากและขนทิ้ง พื้นที่พร้อมใช้งานต่อ</figcaption>
</figure>

<p>สิ่งที่ได้เรียนรู้จากงานนี้: ต้นไม้ที่รากเริ่มดันกำแพงหรือพื้น ควรตัดพร้อมขุดรากในงานเดียว เพราะถ้าตัดแค่ลำต้น รากที่เหลือยังดันโครงสร้างต่อได้</p>

<p><a href="/blogs/tree-cutting-service-root-removal">ดูเคสนี้ฉบับภาษาอังกฤษ (tree cutting service case study)</a> · <a href="/#projects">ดูผลงานเพิ่มเติม</a></p>

<h2>ทำไมลูกค้าเลือกจ้างตัดต้นไม้กับธีรพงษ์ เซอร์วิส?</h2>
<ul class="service-checklist">
  <li><i class="bi bi-check-circle-fill"></i><span><strong>ราคาโปร่งใส</strong> แจ้งช่วงราคาบนเว็บ และใบเสนอราคาระบุชัดว่ารวมขนทิ้งหรือไม่ ไม่มีค่าใช้จ่ายแอบแฝง</span></li>
  <li><i class="bi bi-check-circle-fill"></i><span><strong>ไม่ทิ้งงาน</strong> เป็นบริษัทจดทะเบียน มีที่ตั้งชัดเจนในนนทบุรี ติดต่อได้ทั้งก่อนและหลังงาน</span></li>
  <li><i class="bi bi-check-circle-fill"></i><span><strong>ทำงานปลอดภัย</strong> ใช้อุปกรณ์เซฟตี้ เชือกโรย และกั้นพื้นที่ทุกงาน ประสานการไฟฟ้าเมื่อต้นไม้ติดสายแรงสูง</span></li>
  <li><i class="bi bi-check-circle-fill"></i><span><strong>ครบในทีมเดียว</strong> ตัด ขุดตอ ตัดหญ้า เคลียร์พื้นที่ และขนทิ้ง จบในงานเดียว</span></li>
</ul>

<h2>ติดต่อขอราคารับตัดต้นไม้พร้อมขนทิ้ง ฟรี</h2>
<p>ส่งรูปต้นไม้และโลเคชันมาทาง LINE <strong>@theeraphong</strong> หรือโทร <strong>061-563-9228</strong> ทีมงานตอบกลับพร้อมราคาประเมินเบื้องต้นภายในวันเดียวกันในเวลาทำการ</p>

<div class="well">
  <p><strong>ส่งรูปต้นไม้ทาง LINE ประเมินราคาฟรี</strong></p>
  <p>LINE @theeraphong · โทร 061-563-9228 · สำนักงาน 14 หมู่ 5 ต.บางกร่าง อ.เมืองนนทบุรี จ.นนทบุรี 11000 · จันทร์–เสาร์ 08:00–18:00 น.</p>
  <p><a class="btn btn-primary" href="/contact-us">ขอใบเสนอราคาตัดต้นไม้พร้อมขนทิ้ง</a></p>
</div>

<h2>บริการอื่นที่เกี่ยวข้อง</h2>
<ul class="service-checklist service-checklist--grid">
  <li><i class="bi bi-check-circle-fill"></i><span><a href="/tree-trim">รับจ้างตัดแต่งต้นไม้</a></span></li>
  <li><i class="bi bi-check-circle-fill"></i><span><a href="/clearforest">เคลียร์พื้นที่ ถางป่า</a></span></li>
  <li><i class="bi bi-check-circle-fill"></i><span><a href="/landjustment">ปรับหน้าดิน</a> · <a href="/landfill">ถมดิน</a></span></li>
  <li><i class="bi bi-check-circle-fill"></i><span><a href="/excavator">เช่ารถแบคโฮ</a></span></li>
  <li><i class="bi bi-check-circle-fill"></i><span><a href="/building-demolish">รื้อถอน</a></span></li>
</ul>
HTML;

$faqs = [
    [
        'question' => 'รับตัดต้นไม้พร้อมขนทิ้ง ราคาเท่าไหร่?',
        'answer' => 'ราคารับตัดต้นไม้พร้อมขนทิ้งเริ่มต้น 2,000–4,500 บาทต่อต้นสำหรับต้นเล็กสูงไม่เกิน 6 เมตร ต้นสูง 6–10 เมตรที่โค่นได้อยู่ที่ 5,000–9,000 บาท และต้นสูง 10–15 เมตรที่ต้องตัดทีละท่อนเพราะติดบ้านหรือสายไฟอยู่ที่ 10,000–25,000 บาท ทุกราคารวมค่าขนทิ้งแล้ว ยังไม่รวม VAT ส่วนการขุดตอคิดเพิ่ม 2,500–8,000 บาทต่อตอ',
        'sort_order' => 1,
    ],
    [
        'question' => 'หาคนรับจ้างตัดต้นไม้ใกล้ฉัน ธีรพงษ์ไปได้ไหม?',
        'answer' => 'ถ้าคุณอยู่ในนนทบุรี กรุงเทพมหานคร ปทุมธานี สมุทรปราการ สมุทรสาคร หรือนครปฐม ทีมธีรพงษ์ เซอร์วิสเข้าหน้างานได้ โดยฐานหลักอยู่ที่นนทบุรี พื้นที่บางใหญ่ บางบัวทอง บางกรวย ปากเกร็ด และเมืองนนทบุรีเข้าได้เร็วที่สุด ส่วนจังหวัดอื่นพิจารณาเป็นรายงาน ส่งรูปและโลเคชันทาง LINE เพื่อเช็กคิวได้ทันที',
        'sort_order' => 2,
    ],
    [
        'question' => 'ค่าขนทิ้งรวมในราคาตัดต้นไม้แล้วหรือยัง?',
        'answer' => 'รวมแล้ว ราคาตัดต้นไม้ของธีรพงษ์ เซอร์วิสรวมค่าเก็บกิ่ง ใบ ท่อนไม้ และขนออกนอกพื้นที่ไว้ในราคาต่อต้นแล้ว ใบเสนอราคาจะระบุชัดว่ารวมขนทิ้งหรือไม่ เพื่อไม่ให้มีค่าใช้จ่ายเพิ่มหลังตัดเสร็จ ยกเว้นกรณีลูกค้าต้องการเก็บท่อนไม้ไว้ใช้เอง ซึ่งจะหักส่วนต่างให้',
        'sort_order' => 3,
    ],
    [
        'question' => 'มีรับตัดต้นไม้ฟรีจริงไหม?',
        'answer' => 'มีได้ในบางกรณี คือเมื่อต้นไม้เป็นไม้เนื้อแข็งขนาดใหญ่ ล้มได้ในที่โล่ง และรถเข้าถึงได้ มูลค่าไม้อาจหักลบค่าแรงได้บางส่วนหรือทั้งหมด แต่ต้นไม้ติดบ้าน หลังคา หรือสายไฟ ต้องใช้คนปีนและเชือกโรยทีละท่อน มีความเสี่ยงและต้นทุนสูง จึงมักไม่ฟรี ส่งรูปมาให้ประเมินก่อนได้ว่าต้นของคุณเข้าข่ายหรือไม่',
        'sort_order' => 4,
    ],
    [
        'question' => 'ต้นไม้ใหญ่ติดบ้านหรือสายไฟ ตัดได้ไหม?',
        'answer' => 'ตัดได้ โดยใช้วิธีตัดทีละท่อนแล้วโรยเชือกลงมา ไม่โค่นทั้งต้น เพื่อไม่ให้กิ่งกระแทกหลังคา รั้ว หรือสายไฟ ถ้าต้นไม้แตะสายไฟฟ้าแรงสูงหรือสายเมนของการไฟฟ้า ทีมงานจะประสานการไฟฟ้าในพื้นที่ให้ดำเนินการส่วนที่ติดสายก่อนเริ่มงาน งานลักษณะนี้มีราคาอยู่ที่ 10,000–25,000 บาทต่อต้น',
        'sort_order' => 5,
    ],
    [
        'question' => 'ตัดต้นไม้ในที่ดินตัวเองต้องขออนุญาตไหม?',
        'answer' => 'โดยทั่วไปต้นไม้ที่ขึ้นในที่ดินที่มีเอกสารสิทธิ์ของคุณเองตัดได้โดยไม่ต้องขออนุญาต แต่ถ้าต้นไม้อยู่ริมถนนหรือที่สาธารณะ ต้องติดต่อสำนักงานเขตหรือเทศบาลก่อน และถ้าอยู่ในหมู่บ้านจัดสรรหรือคอนโด ควรแจ้งนิติบุคคล ถ้าไม่แน่ใจ ทีมงานช่วยแนะนำได้ตอนประเมินราคา',
        'sort_order' => 6,
    ],
    [
        'question' => 'ตัดหญ้าและเคลียร์พื้นที่ไปพร้อมกันได้ไหม?',
        'answer' => 'ได้ ถ้าคุณกำลังหาคนรับจ้างตัดหญ้าใกล้ฉันอยู่ด้วย สามารถรวมงานตัดหญ้า ถางพง และเคลียร์พื้นที่ไว้ในทีมเดียวกับงานตัดต้นไม้ได้ ช่วยประหยัดค่าเดินทางและค่าขนทิ้งที่ต้องจ่ายซ้ำ แจ้งขนาดพื้นที่โดยประมาณมาพร้อมรูปต้นไม้ แล้วทีมงานจะคิดราคารวมให้ในใบเสนอราคาเดียว',
        'sort_order' => 7,
    ],
];

$prices = [
    [
        'sku' => 'TREE-RM-SMALL',
        'name' => 'โค่นต้นเล็ก สูงไม่เกิน 6 ม. (รวมขนทิ้ง)',
        'price_type' => 'range',
        'price' => 2000,
        'max_price' => 4500,
        'unit' => 'ต้น',
        'sort_order' => 1,
    ],
    [
        'sku' => 'TREE-RM-OPEN',
        'name' => 'โค่นต้นไม้ พื้นที่โล่ง (รวมขนทิ้ง)',
        'price_type' => 'range',
        'price' => 5000,
        'max_price' => 9000,
        'unit' => 'ต้น',
        'sort_order' => 2,
    ],
    [
        'sku' => 'TREE-RM-SECTION',
        'name' => 'ตัดทีละท่อน ติดบ้าน/สายไฟ (รวมขนทิ้ง)',
        'price_type' => 'range',
        'price' => 10000,
        'max_price' => 25000,
        'unit' => 'ต้น',
        'sort_order' => 3,
    ],
];

$scopes = [
    'โค่นต้นไม้ทั้งต้น',
    'ตัดต้นไม้ทีละท่อน (ติดบ้าน/สายไฟ)',
    'ขุดตอ ถอนราก',
    'เก็บกิ่งใบและขนทิ้งด้วยรถ 6 ล้อ',
    'กวาดพื้นที่ให้สะอาดหลังงาน',
    'ตัดหญ้าและเคลียร์พื้นที่ (งานเสริม)',
];

if (mb_strlen($metaTitle) > 255) {
    fwrite(STDERR, 'meta_title too long: '.mb_strlen($metaTitle)."\n");
    exit(1);
}

if (mb_strlen($metaDes) > 255) {
    fwrite(STDERR, 'meta_des too long: '.mb_strlen($metaDes)."\n");
    exit(1);
}

DB::transaction(function () use ($description, $metaTitle, $metaDes, $h1, $content, $faqs, $prices, $scopes, $heroPath) {
    $service = Service::query()->firstOrNew(['slug' => 'tree-removal']);
    $service->fill([
        'service_category_id' => 1, // งานดินและเตรียมพื้นที่
        'title' => 'ตัดต้นไม้พร้อมขนทิ้ง',
        'slug' => 'tree-removal',
        'meta_title' => $metaTitle,
        'meta_des' => $metaDes,
        'description' => $description,
        'h1' => $h1,
        'content' => $content,
        'schema_type' => 'รับจ้างตัดต้นไม้พร้อมขนทิ้ง',
        'is_active' => true,
        'icon_name' => 'bi-tree',
        'dur' => '1–3 วัน',
        'img_1' => $heroPath,
        'img_2' => 'images/blogs/big-tree-cutting-price/after-root-removed.webp',
        'rating_value' => 5,
        'review_count' => 0,
    ]);
    $service->save();

    Faq::query()->where('service_id', $service->id)->delete();
    foreach ($faqs as $faq) {
        Faq::create([
            'service_id' => $service->id,
            'question' => $faq['question'],
            'answer' => $faq['answer'],
            'sort_order' => $faq['sort_order'],
            'is_active' => true,
        ]);
    }

    ServicePrice::query()->where('service_id', $service->id)->delete();
    foreach ($prices as $row) {
        ServicePrice::create([
            'service_id' => $service->id,
            'sku' => $row['sku'],
            'name' => $row['name'],
            'price_type' => $row['price_type'],
            'price' => $row['price'],
            'max_price' => $row['max_price'],
            'unit' => $row['unit'],
            'price_currency' => 'THB',
            'sort_order' => $row['sort_order'],
            'is_active' => true,
        ]);
    }

    ServiceScope::query()->where('service_id', $service->id)->delete();
    foreach ($scopes as $index => $name) {
        ServiceScope::create([
            'service_id' => $service->id,
            'name' => $name,
            'group' => 'included',
            'sort_order' => $index + 1,
            'is_active' => true,
        ]);
    }

    // Internal links into /tree-removal
    $trim = Service::query()->where('slug', 'tree-trim')->first();
    if ($trim && is_string($trim->content) && ! str_contains($trim->content, '/tree-removal')) {
        $updated = preg_replace(
            '#(<h3[^>]*>เก็บกิ่งใบและขนเศษ</h3><p>)(.*?)(</p>)#su',
            '$1$2 หากต้องการโค่นทั้งต้นพร้อมขนทิ้งจบในงานเดียว ดูหน้า <a href="/tree-removal">รับตัดต้นไม้พร้อมขนทิ้ง</a>$3',
            $trim->content,
            1,
            $count
        );
        if ($count > 0) {
            $trim->content = $updated;
            $trim->save();
            echo "linked from tree-trim\n";
        } else {
            $trim->content .= '<p>หากต้องการโค่นทั้งต้น พร้อมขุดตอและขนทิ้งจบในงานเดียว ดูหน้า <a href="/tree-removal">รับตัดต้นไม้พร้อมขนทิ้ง</a></p>';
            $trim->save();
            echo "linked from tree-trim (appended)\n";
        }
    }

    $clear = Service::query()->where('slug', 'clearforest')->first();
    if ($clear && is_string($clear->content) && ! str_contains($clear->content, '/tree-removal')) {
        $clear->content .= '<p>มีต้นไม้ใหญ่ที่ต้องโค่นและขนทิ้งแยกจากงานถางป่า? ดูบริการ <a href="/tree-removal">รับตัดต้นไม้พร้อมขนทิ้ง</a> ได้เพิ่มเติม</p>';
        $clear->save();
        echo "linked from clearforest\n";
    }

    $blog = Blog::query()->where('slug', 'big-tree-cutting-price')->first();
    if ($blog && is_string($blog->content) && ! str_contains($blog->content, '/tree-removal')) {
        $blog->content = str_replace(
            'ดูที่หน้า <a href="/tree-trim">รับจ้างตัดแต่งต้นไม้ กรุงเทพฯ ปริมณฑล</a>',
            'ดูที่หน้า <a href="/tree-trim">รับจ้างตัดแต่งต้นไม้ กรุงเทพฯ ปริมณฑล</a> หรือถ้าต้องการโค่นทั้งต้นพร้อมขนทิ้ง ดู <a href="/tree-removal">รับตัดต้นไม้พร้อมขนทิ้ง ราคา</a>',
            $blog->content
        );

        if (! str_contains($blog->content, '/tree-removal')) {
            $blog->content = str_replace(
                '<a class="btn btn-default" href="/tree-trim">ดูบริการตัดแต่งต้นไม้</a>',
                '<a class="btn btn-default" href="/tree-removal">รับตัดต้นไม้พร้อมขนทิ้ง ราคา</a>'."\n".'    <a class="btn btn-default" href="/tree-trim">ดูบริการตัดแต่งต้นไม้</a>',
                $blog->content
            );
        } else {
            $blog->content = str_replace(
                '<a class="btn btn-default" href="/tree-trim">ดูบริการตัดแต่งต้นไม้</a>',
                '<a class="btn btn-default" href="/tree-removal">รับตัดต้นไม้พร้อมขนทิ้ง ราคา</a>'."\n".'    <a class="btn btn-default" href="/tree-trim">ดูบริการตัดแต่งต้นไม้</a>',
                $blog->content
            );
        }

        // Near price table summary / closing CTA paragraph
        if (! str_contains($blog->content, 'href="/tree-removal">รับตัดต้นไม้พร้อมขนทิ้ง ราคา</a>')) {
            $blog->content = str_replace(
                'ดูขอบเขตบริการทั้งหมดได้ที่หน้า <a href="/tree-trim">บริการรับตัดต้นไม้ใหญ่และตัดแต่งต้นไม้ของธีรพงษ์เซอร์วิส</a>',
                'ถ้าต้องการโค่นพร้อมขนทิ้งจบในงานเดียว ดูหน้า <a href="/tree-removal">รับตัดต้นไม้พร้อมขนทิ้ง ราคา</a> หรือดูขอบเขตงานตัดแต่งที่หน้า <a href="/tree-trim">บริการรับตัดต้นไม้ใหญ่และตัดแต่งต้นไม้ของธีรพงษ์เซอร์วิส</a>',
                $blog->content
            );
        }

        $blog->save();
        echo "linked from blog big-tree-cutting-price\n";
    }

    echo "OK service #{$service->id} tree-removal\n";
    echo 'meta_title '.mb_strlen($metaTitle)."\n";
    echo 'meta_des '.mb_strlen($metaDes)."\n";
    echo "hero {$heroPath}\n";
});
