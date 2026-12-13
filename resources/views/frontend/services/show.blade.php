@extends('layouts.frontend')

@section('content')

@php
    $isElectricalWiring = $service->slug === 'electrical-wiring';
    $isElectrician = $service->slug === 'electrician-near-me';
    $isSolar = $service->slug === 'solar-cell-installation';
    $isTreeRemoval = $service->slug === 'tree-removal';
    $isTreeTrim = $service->slug === 'tree-trim';
    $warrantyLabel = match (true) {
        $isElectricalWiring, $isElectrician => 'รับประกัน 1 ปี',
        $isSolar => 'รับประกันงานติดตั้ง 2 ปี',
        $isTreeRemoval => 'รวมค่าขนทิ้งแล้ว',
        $isTreeTrim => 'รับประกันงาน 2 ปี',
        default => 'รับประกัน 2 ปี',
    };
    $heroAlt = $isTreeRemoval
        ? 'ทีมงานธีรพงษ์ เซอร์วิส รับจ้างตัดต้นไม้ใหญ่พร้อมขนทิ้ง นนทบุรี'
        : $service->title;
@endphp

{{-- ============ SERVICE HERO ============ --}}
<section class="relative overflow-hidden bg-gradient-to-b from-surface to-white">
    <div class="pointer-events-none absolute -top-24 right-0 h-[480px] w-[480px] rounded-full bg-accent/10 blur-3xl"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 py-16 lg:py-20 grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
        <div>
            <span class="inline-flex items-center gap-2 text-accent font-semibold tracking-[0.18em] text-xs uppercase">
                <span class="w-7 h-px bg-accent"></span>
                {{ $service->category?->name ?? 'บริการของเรา' }}
            </span>
            <div class="mt-5 flex items-center gap-4">
                <span class="grid place-items-center w-16 h-16 rounded-2xl bg-accent/8 text-accent text-3xl shrink-0"><x-icon :name="$service->icon_name" />
                </span>
                <h1 class="text-[clamp(1.9rem,3.6vw,3rem)] font-bold leading-[1.2] tracking-tight text-navy-900">
                    {{ $service->h1 ?: $service->title }}
                </h1>
            </div>
            @if ($service->description)
                <p class="mt-5 text-lg leading-relaxed text-ink2 max-w-xl">{{ $service->plain_description }}</p>
            @endif

            <div class="mt-7 flex flex-wrap gap-x-8 gap-y-3 text-[15px] text-ink2">
                @if ($service->activePrice)
                    <span>
                        <x-icon name="cash-coin" class="text-accent mr-1.5 inline-block" />
                        เริ่มต้น {{ number_format((float) $service->activePrice->price, 0) }} / {{ $service->activePrice->unit }}
                    </span>
                @endif
                @if ($service->dur)
                    <span>
                        <x-icon name="calendar-check" class="text-accent mr-1.5 inline-block" />
                        ระยะงาน {{ $service->dur }}
                    </span>
                @endif
                <span><x-icon name="patch-check-fill" class="text-accent mr-1.5 inline-block" /> {{ $warrantyLabel }}</span>
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ config('company.line_official') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl bg-accent px-6 py-3.5 font-semibold text-white shadow-lg shadow-navy-900/20 hover:bg-navy-900 transition">
                    {{ $isTreeRemoval ? 'ส่งรูปทาง LINE ประเมินราคาฟรี' : 'ขอใบเสนอราคาฟรี' }} <x-icon name="arrow-right" />
                </a>
                <a href="tel:{{ $contactPhone['phone'] }}" data-placement="service-hero" class="inline-flex items-center gap-2 rounded-xl border border-navy-900 px-6 py-3.5 font-semibold text-navy-900 hover:bg-navy-900 hover:text-white transition">
                    <x-icon name="telephone-fill" /> โทรปรึกษาช่าง@if ($isTreeRemoval) {{ $contactPhone['phone_formatted'] }}@endif
                </a>
            </div>
        </div>

        <div class="relative">
            <div class="relative aspect-4/5 overflow-hidden rounded-2xl shadow-2xl shadow-navy-900/30">
                @if ($service->img_1)
                    <img src="{{ Storage::disk('s3')->url($service->img_1) }}?width=900&format=webp&fit=cover"
                         alt="{{ $heroAlt }}" width="800" height="1000" loading="eager" fetchpriority="high" decoding="async"
                         class="h-full w-full object-cover" />
                @else
                    <img src="https://images.unsplash.com/photo-1517089596392-fb9a9033e05b?w=900&q=80&auto=format&fit=crop"
                         alt="{{ $heroAlt }}" width="800" height="1000" loading="eager" fetchpriority="high" decoding="async"
                         class="h-full w-full object-cover" />
                @endif
                <div class="absolute inset-x-5 bottom-5 flex items-center gap-4 rounded-xl bg-white/95 backdrop-blur p-4 shadow-xl">
                    <span class="grid place-items-center w-11 h-11 rounded-lg bg-navy-900 text-white text-xl"><x-icon name="patch-check-fill" />
                    </span>
                    <div>
                        @if ($isElectricalWiring || $isElectrician)
                            <div class="font-bold text-navy-900 text-[15px]">รับประกันงาน 1 ปี</div>
                            <div class="text-[13px] text-muted">สายไฟและอุปกรณ์มาตรฐาน มอก.</div>
                        @elseif ($isSolar)
                            <div class="font-bold text-navy-900 text-[15px]">รับประกันงานติดตั้ง 2 ปี</div>
                            <div class="text-[13px] text-muted">แผงและอินเวอร์เตอร์ตามเงื่อนไขผู้ผลิต</div>
                        @elseif ($isTreeRemoval)
                            <div class="font-bold text-navy-900 text-[15px]">รวมค่าขนทิ้งในใบเสนอราคา</div>
                            <div class="text-[13px] text-muted">ตัด · ขุดตอ · ขนทิ้ง จบในงานเดียว</div>
                        @elseif ($isTreeTrim)
                            <div class="font-bold text-navy-900 text-[15px]">รับประกันงานตัดแต่ง 2 ปี</div>
                            <div class="text-[13px] text-muted">เก็บกิ่งใบและทำความสะอาดหลังงาน</div>
                        @else
                            <div class="font-bold text-navy-900 text-[15px]">รับประกันงาน 2 ปีเต็ม</div>
                            <div class="text-[13px] text-muted">คำนวณโครงสร้างโดยวิศวกร · ใบ กว. ถูกต้อง</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@unless ($isElectricalWiring || $isElectrician)
    <x-frontend.trust />
@endunless

@if ($service->products->isNotEmpty())
    <x-frontend.service.products :service="$service" />
@endif

{{-- ============ OVERVIEW + SCOPE ============ --}}
<section class="mx-auto max-w-7xl px-4 sm:px-6 py-20 lg:py-24">
    <div class="mx-auto flex max-w-4xl flex-col gap-12 lg:gap-16 min-w-0">
        <div class="min-w-0">
            @if ($service->content)
                <div class="service-content">
                    {!! $service->rendered_content !!}
                </div>
            @elseif ($service->description)
                <div class="service-content">
                    <p class="service-kicker"><span class="service-kicker-line"></span>รายละเอียดบริการ</p>
                    {!! $service->rendered_description !!}
                </div>
            @endif

            @if ($service->scopes->isNotEmpty())
                <{{ $isTreeRemoval ? 'p' : 'h3' }} class="mt-10 text-xl font-bold text-navy-900">งานนี้รวมอะไรบ้าง</{{ $isTreeRemoval ? 'p' : 'h3' }}>
                <ul class="mt-4 grid sm:grid-cols-2 gap-x-6 gap-y-3 text-[15px] text-ink2">
                    @foreach ($service->scopes as $scope)
                        <li class="flex items-start gap-2.5 min-w-0">
                            <x-icon name="check-circle-fill" class="text-accent mt-1 shrink-0" />
                            <span class="min-w-0 break-words">{{ $scope->name }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <aside class="mx-auto w-full max-w-2xl min-w-0">
            <div class="rounded-2xl border border-line bg-surface p-5 sm:p-7">
                <div class="flex items-end justify-between gap-3 min-w-0">
                    <div class="min-w-0">
                        <div class="text-[13px] text-muted">ราคาเริ่มต้น</div>
                        <div class="font-mono text-3xl font-bold text-navy-900 tracking-tight tabular-nums break-words">
                            @if ($service->activePrice)
                                {{ number_format((float) $service->activePrice->price, 0) }}
                                <span class="text-base font-sans font-medium text-ink2">/ {{ $service->activePrice->unit }}</span>
                            @else
                                สอบถาม
                            @endif
                        </div>
                    </div>
                    <span class="shrink-0 rounded-full bg-hivis/20 text-accent text-[13px] font-semibold px-3 py-1.5">ประเมินฟรี</span>
                </div>
                @php
                    $surveyPrice = $service->activePrices->first(
                        fn ($price) => str_contains((string) $price->name, 'สำรวจ')
                    );
                @endphp
                <p class="mt-2 text-[14px] text-muted">
                    @if ($isElectricalWiring || $isElectrician)
                        *ราคาจริงขึ้นกับหน้างาน ขนาด และวัสดุที่เลือก ส่งรูปประเมินผ่าน LINE ได้ฟรี หากต้องการให้ช่างดูหน้างาน ค่าบริการเริ่มต้น 1,500 บาท ขึ้นกับระยะทาง และหักคืนเมื่อตกลงจ้างงาน
                    @elseif ($isSolar)
                        *ราคาเริ่มต้นสำหรับระบบบนหลังคาที่โครงสร้างรับน้ำหนักได้ ราคาจริงขึ้นกับชนิดหลังคา ระยะเดินสาย และสเปกอุปกรณ์ ส่งรูปหลังคากับบิลค่าไฟประเมินผ่าน LINE ได้ฟรี หากลงสำรวจหน้างาน เริ่มต้น 1,500 บาท และหักลดเมื่อว่าจ้าง
                    @elseif ($isTreeRemoval)
                        *ราคาเริ่มต้นสำหรับต้นเล็กสูงไม่เกิน 6 เมตร เข้าถึงง่าย รวมค่าเก็บกิ่งและขนทิ้งแล้ว (ยังไม่รวม VAT) ราคาจริงขึ้นกับความสูง ตำแหน่ง และทางเข้ารถ ส่งรูปประเมินผ่าน LINE ได้ฟรี หากลงสำรวจหน้างานจริง 1,500 บาท (หักคืนเมื่อจ้างงาน)
                    @else
                        * ราคาจริงขึ้นกับหน้างาน ขนาด และวัสดุที่เลือก — ประเมินเบื้องต้นฟรีผ่าน LINE เมื่อส่งรูปและรายละเอียดครบ หากลงสำรวจหน้างานจริง {{ $surveyPrice ? \App\Support\ServicePriceRenderer::format($surveyPrice).' บาท' : 'เริ่มต้น 1,500 บาท' }} (หักลดเมื่อว่าจ้าง)
                    @endif
                </p>

                @if ($service->dur)
                    <div class="mt-4 flex items-start gap-2.5 rounded-xl bg-navy-900/5 px-3.5 py-2.5 text-[13px] text-navy-900 min-w-0">
                        <x-icon name="calendar-check" class="text-accent text-base shrink-0 mt-0.5" />
                        <span class="min-w-0 break-words">ระยะเวลางานโดยประมาณ <b class="font-semibold">{{ $service->dur }}</b></span>
                    </div>
                @endif

                <a href="/#contact" class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-accent px-6 py-3.5 font-semibold text-white hover:bg-navy-900 transition">
                    ขอใบเสนอราคางานนี้ <x-icon name="arrow-right" />
                </a>
                <a href="tel:{{ $contactPhone['phone'] }}" data-placement="service-sidebar" class="mt-2.5 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-line bg-white px-6 py-3 font-semibold text-navy-900 hover:border-navy-900 transition">
                    <x-icon name="telephone-fill" class="text-accent" /> {{ $contactPhone['phone_formatted'] }}
                </a>
                <a href="{{ route('frontend.services.index') }}#{{ $service->slug }}" class="mt-2.5 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-line bg-white px-6 py-3 font-semibold text-navy-900 hover:border-navy-900 transition">
                    <x-icon name="arrow-left" /> กลับหน้าบริการ
                </a>
            </div>
        </aside>
    </div>
</section>

{{-- ============ PRICING TABLE ============ --}}
@unless ($isTreeRemoval)
    {{-- tree-removal shows its price table inside the main content --}}
    <x-frontend.service.price-table :service="$service" />
@endunless

{{-- ============ PROCESS ============ --}}
<section class="bg-surface">
    <x-frontend.process :steps="$steps" />
</section>

{{-- ============ RELATED PROJECTS ============ --}}
@if ($portfolios->isNotEmpty())
    <section class="mx-auto max-w-7xl px-4 sm:px-6 py-20 lg:py-24">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-10">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 text-accent font-semibold tracking-[0.18em] text-xs uppercase">
                    <span class="w-7 h-px bg-accent"></span> ผลงานที่เกี่ยวข้อง
                </span>
                <h2 class="mt-4 text-3xl lg:text-4xl font-bold tracking-tight text-navy-900 leading-tight">
                    ตัวอย่างงาน{{ $service->title }}ที่เราทำมา
                </h2>
            </div>
            <a href="{{ route('home') }}#projects" class="inline-flex items-center gap-1.5 text-accent font-semibold text-[15px] hover:gap-2.5 transition-all">
                ดูผลงานทั้งหมด <x-icon name="arrow-right" />
            </a>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($portfolios as $portfolio)
                <a href="{{ route('home') }}#projects"
                   class="group relative block aspect-4/3 overflow-hidden rounded-2xl ring-1 ring-line">
                    <img src="{{ $portfolio->cover_image ?: 'https://images.unsplash.com/photo-1517089596392-fb9a9033e05b?w=900&q=80&auto=format&fit=crop' }}"
                         alt="{{ $portfolio->title }}"
                         loading="lazy" decoding="async" width="900" height="675"
                         class="absolute inset-0 h-full w-full object-cover group-hover:scale-105 transition duration-500" />
                    <div class="absolute inset-0 bg-gradient-to-t from-navy-950/85 via-navy-950/15 to-transparent"></div>
                    <div class="absolute inset-0 p-5 flex flex-col justify-end text-white">
                        <span class="self-start rounded-full bg-white/20 backdrop-blur px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide">
                            {{ $service->title }}
                        </span>
                        <h3 class="mt-2.5 text-lg font-bold">{{ $portfolio->title }}</h3>
                        @if ($portfolio->meta)
                            <p class="text-[13px] text-white/75">{{ $portfolio->meta }}</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endif

{{-- ============ SERVICE FAQ ============ --}}
@if ($service->faqs->isNotEmpty())
    <section class="bg-surface">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 py-20 lg:py-24">
            <div class="grid lg:grid-cols-12 gap-10 lg:gap-16">
                <div class="lg:col-span-5">
                    <span class="inline-flex items-center gap-2 text-accent font-semibold tracking-[0.18em] text-xs uppercase">
                        <span class="w-7 h-px bg-accent"></span> คำถามที่พบบ่อย
                    </span>
                    <h2 class="mt-4 text-3xl lg:text-4xl font-bold tracking-tight text-navy-900 leading-tight">เรื่องที่ลูกค้ามักถามก่อนเริ่มงาน</h2>
                    <p class="mt-4 text-lg text-ink2 leading-relaxed">
                        ไม่พบคำตอบที่ต้องการ? โทร
                        <a href="tel:{{ $contactPhone['phone'] }}" data-placement="service-faq" class="font-mono tabular-nums text-accent font-semibold">{{ $contactPhone['phone_formatted'] }}</a>
                        ทีมงานพร้อมตอบทุกวัน {{ config('company.open_hours') }}
                    </p>
                </div>
                <div class="lg:col-span-7 space-y-3">
                    @foreach ($service->faqs as $faq)
                        <details @class([
                            'group rounded-2xl border border-line bg-white px-5 [&_summary::-webkit-details-marker]:hidden',
                        ]) @if($loop->first) open @endif>
                            <summary class="flex cursor-pointer items-center justify-between gap-4 py-4 font-semibold text-navy-900">
                                {{ $faq->question }}
                                <x-icon name="plus-lg" class="text-accent transition group-open:rotate-45" />
                            </summary>
                            <p class="pb-5 -mt-1 text-[15px] text-ink2 leading-relaxed">{{ $faq->answer }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif

{{-- ============ OTHER SERVICES ============ --}}
@if ($otherServices->isNotEmpty())
    <x-frontend.services
        :services="$otherServices"
        :total-services="$totalOtherServices"
        :description="$isElectricalWiring || $isElectrician
            ? 'ทีมงานรับเหมาระบบไฟฟ้า สายสัญญาณ และงานก่อสร้างนอกตัวบ้าน ในกรุงเทพฯ และปริมณฑล'
            : ($isSolar
                ? 'ติดตั้งโซล่าเซลล์ไปด้วยกันได้กับงานเดินสายไฟ ตู้ไฟ และงานก่อสร้างนอกตัวบ้าน ในกรุงเทพฯ และปริมณฑล'
                : null)"
    />
@endif

@if (! empty($serviceSchemaLd['@graph']))
<script type="application/ld+json">
{!! json_encode($serviceSchemaLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
@endif

@endsection
