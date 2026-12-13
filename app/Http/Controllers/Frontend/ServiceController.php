<?php

namespace App\Http\Controllers\Frontend;
use App\Models\Service;

use App\Http\Controllers\Controller;
use App\Support\CompanyPhone;
use App\Support\ServicePageSchema;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = Service::query()
            ->with(['prices', 'activePrice', 'scopes'])
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $compareColumns = config('frontend.service_compare.columns');

        $hero = [
            'current' => 'บริการทั้งหมด',
            'eyebrow' => 'บริการของเรา',
            'title' => 'งานก่อสร้างนอกตัวบ้าน<br/>ครบจบในที่เดียว',
            'description' => 'ทีมช่างเฉพาะทาง ' . config('company.team_size') . ' คน รับงานตั้งแต่โปรเจกต์เล็ก 5 ตร.ม. ถึงโครงการขนาดใหญ่ — ในเขตกรุงเทพฯ และปริมณฑล พร้อมรับประกันงาน 2 ปี',
            'badges' => [
                ['icon' => 'bi-clock', 'text' => 'ประเมินเบื้องต้นฟรีผ่าน LINE'],
                ['icon' => 'bi-shield-check', 'text' => 'รับประกันงาน 2 ปีเต็ม'],
                ['icon' => 'bi-file-earmark-text', 'text' => 'BOQ ละเอียดทุกรายการ'],
                ['icon' => 'bi-award', 'text' => 'ใบอนุญาตก่อสร้าง ระดับ ค'],
            ],
        ];

        return view('frontend.services.index', compact('services', 'compareColumns', 'hero'))
            ->with('hideLayoutBreadcrumb', true);
        // return "services";
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        $service = Service::query()
            ->with([
                'activePrice',
                'activePrices',
                'scopes',
                'products',
                'category',
                'faqs' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order'),
            ])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $allOtherServices = Service::query()
            ->with('activePrice')
            ->where('is_active', true)
            ->where('id', '!=', $service->id)
            ->orderBy('id')
            ->get();

        $otherServices = $allOtherServices->take(config('frontend.services_list.home_limit', 4));
        $totalOtherServices = $allOtherServices->count();

        $portfolios = $service->portfolios()
            ->latest()
            ->limit(3)
            ->get();

        $steps = match ($service->slug) {
            'electrical-wiring' => [
                ['icon' => 'bi-chat-left-text', 'label' => 'STEP 01', 'title' => 'ปรึกษา & ประเมินราคา', 'desc' => 'ประเมินเบื้องต้นผ่าน LINE ฟรี หรือนัดช่างดูหน้างานภายใน 1–3 วัน (ค่าบริการเริ่มต้น 1,500 บาท หักคืนเมื่อจ้างงาน)'],
                ['icon' => 'bi-rulers', 'label' => 'STEP 02', 'title' => 'เสนอราคา', 'desc' => 'ส่งรายการจุดพร้อม BOQ ละเอียดทุกรายการภายใน 1–3 วันทำการ'],
                ['icon' => 'bi-cone-striped', 'label' => 'STEP 03', 'title' => 'ลงมือติดตั้ง', 'desc' => 'เริ่มงานพร้อมรายงานความคืบหน้าและรูปถ่ายในพอร์ทัล'],
                ['icon' => 'bi-shield-check', 'label' => 'STEP 04', 'title' => 'ส่งมอบ & รับประกัน', 'desc' => 'ทดสอบระบบและตรวจรับงานพร้อมเจ้าของบ้าน รับประกันงาน 1 ปี'],
            ],
            'electrician-near-me' => [
                ['icon' => 'bi-chat-left-text', 'label' => 'STEP 01', 'title' => 'ส่งรูปหรือแจ้งอาการ', 'desc' => 'ส่งรูปตู้ไฟหรือจุดที่มีปัญหาทาง LINE หรือโทร ช่างประเมินเบื้องต้นและแจ้งช่วงราคาภายในวันเดียวกัน'],
                ['icon' => 'bi-rulers', 'label' => 'STEP 02', 'title' => 'ตรวจหน้างานและเสนอราคา', 'desc' => 'ในนนทบุรีนัดได้ภายใน 1–2 วัน วัดและหาสาเหตุจริง แล้วส่งใบเสนอราคาแยกค่าแรงกับค่าอุปกรณ์ก่อนเริ่มงาน'],
                ['icon' => 'bi-lightning-charge-fill', 'label' => 'STEP 03', 'title' => 'ลงมือทำเฉพาะวงจร', 'desc' => 'ปิดไฟเฉพาะวงจรที่ทำ งานจุดเล็กเสร็จในวันเดียว งานเดินสายทั้งหลังใช้เวลาประมาณ 3–7 วัน'],
                ['icon' => 'bi-shield-check', 'label' => 'STEP 04', 'title' => 'ทดสอบและส่งมอบ', 'desc' => 'วัดค่าฉนวน ทดสอบเครื่องตัดไฟรั่ว ติดป้ายระบุวงจรในตู้ไฟ รับประกันฝีมือการติดตั้ง 1 ปี'],
            ],
            'solar-cell-installation' => [
                ['icon' => 'bi-chat-left-text', 'label' => 'STEP 01', 'title' => 'ส่งรูปหลังคาและบิลค่าไฟ', 'desc' => 'ประเมินขนาดระบบเบื้องต้นผ่าน LINE ฟรี หรือนัดช่างดูหลังคา (ค่าสำรวจเริ่มต้น 1,500 บาท หักลดเมื่อว่าจ้าง)'],
                ['icon' => 'bi-rulers', 'label' => 'STEP 02', 'title' => 'ออกแบบและเสนอราคา', 'desc' => 'ตรวจโครงสร้างหลังคา ทิศแดด และตู้ไฟ แล้วส่งรายการอุปกรณ์พร้อมราคาภายใน 1–3 วันทำการ'],
                ['icon' => 'bi-sun-fill', 'label' => 'STEP 03', 'title' => 'ติดตั้งบนหลังคา', 'desc' => 'ยึดโครง วางแผง ติดตั้งอินเวอร์เตอร์ เดินสาย และเชื่อมเข้าตู้ไฟ พร้อมรูปความคืบหน้า'],
                ['icon' => 'bi-shield-check', 'label' => 'STEP 04', 'title' => 'ทดสอบและส่งมอบ', 'desc' => 'ตรวจการผลิตไฟ ส่งผลทดสอบและเอกสาร รับประกันงานติดตั้ง 2 ปี'],
            ],
            'tree-removal' => [
                ['icon' => 'bi-chat-left-text', 'label' => 'STEP 01', 'title' => 'ส่งรูปทาง LINE', 'desc' => 'ส่งรูปต้นไม้ รูปรอบ ๆ และตำแหน่งหน้างาน ประเมินราคาเบื้องต้นฟรี ภายในวันเดียวกันในเวลาทำการ'],
                ['icon' => 'bi-rulers', 'label' => 'STEP 02', 'title' => 'ยืนยันใบเสนอราคา', 'desc' => 'ระบุจำนวนต้น วิธีตัด ค่าขนทิ้ง และวันทำงาน — สำรวจหน้างาน 1,500 บาท (หักคืนเมื่อจ้าง) หากประเมินจากรูปไม่ได้'],
                ['icon' => 'bi-tree', 'label' => 'STEP 03', 'title' => 'ตัด ขุดตอ และขนทิ้ง', 'desc' => 'กั้นพื้นที่ ตัดตามแผน ขุดตอถ้ามีในงาน แล้วขนเศษด้วยรถ 6 ล้อของบริษัท'],
                ['icon' => 'bi-shield-check', 'label' => 'STEP 04', 'title' => 'เก็บกวาดและส่งมอบ', 'desc' => 'กวาดพื้นที่ให้สะอาด ให้ลูกค้าตรวจรับงาน งานทั่วไป 1–3 ต้นเสร็จใน 1 วัน'],
            ],
            default => [
                ['icon' => 'bi-chat-left-text', 'label' => 'STEP 01', 'title' => 'ปรึกษา & ประเมินหน้างาน', 'desc' => 'ส่งรายละเอียดและรูปหน้างานทาง LINE ประเมินเบื้องต้นฟรี — หรือนัดลงสำรวจจริง (เริ่มต้น 1,500 บาท หักลดเมื่อว่าจ้าง)'],
                ['icon' => 'bi-rulers', 'label' => 'STEP 02', 'title' => 'ออกแบบ & เสนอราคา', 'desc' => 'ส่งแบบโครงสร้างพร้อม BOQ ละเอียดทุกรายการใน 5–7 วันทำการ'],
                ['icon' => 'bi-cone-striped', 'label' => 'STEP 03', 'title' => 'ก่อสร้างจริง', 'desc' => 'เริ่มงานพร้อมรายงานความคืบหน้ารายสัปดาห์ + รูปถ่ายในพอร์ทัล'],
                ['icon' => 'bi-shield-check', 'label' => 'STEP 04', 'title' => 'ส่งมอบ & รับประกัน', 'desc' => 'ตรวจรับงานพร้อมเจ้าของบ้าน รับประกันงานก่อสร้าง 2 ปีเต็ม'],
            ],
        };

        $serviceSchemaLd = ServicePageSchema::graph($service);
        $contactPhone = CompanyPhone::forService($service);

        $breadcrumbCurrent = $service->title;
        $breadcrumbParents = [
            ['label' => 'บริการทั้งหมด', 'url' => route('frontend.services.index')],
        ];

        return view('frontend.services.show', compact(
            'service',
            'otherServices',
            'totalOtherServices',
            'portfolios',
            'steps',
            'serviceSchemaLd',
            'contactPhone',
            'breadcrumbCurrent',
            'breadcrumbParents',
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function soilCalculate()
    {
        $hero = [
            'current' => 'คำนวณดินถม',
            'eyebrow' => 'เครื่องมือช่วยวางแผน',
            'title' => 'คำนวณปริมาณดินถม<br/><span class="text-hivis">ได้ทันที ฟรี ไม่ต้องสมัคร</span>',
            'description' => 'กรอกขนาดที่ดิน (ไร่ · งาน · วา) และความสูงที่ต้องการถม — ระบบคำนวณปริมาณดิน จำนวนรถ และราคาโดยประมาณให้อัตโนมัติ',
        ];

        return view('frontend.services.soil-calculate', compact('hero'))
            ->with('hideLayoutBreadcrumb', true);
    }
}
