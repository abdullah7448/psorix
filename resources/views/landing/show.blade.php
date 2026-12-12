@extends('layouts.store')

{{--
  Psorix landing page — Brand Book 1.0.
  Funnel (ch.11 hook frame): সমস্যা → সহমর্মিতা → তথ্য → বাস্তবসম্মত করণীয়
  Emotion: লজ্জা → জাগরণ → যত্ন → আত্মবিশ্বাস, and "পাশে থাকা" after the order.
  Rules kept: no cure / time guarantees ("১০ মিনিটে", "100%", "সেরে যাবে"), "প্রাকৃতিক যত্ন" not "চিকিৎসা",
  customer experience told as experience, doctor first for open wounds, no competitor names.
  Everything the JS relies on (ids, data-* attributes, .yt, .fld, .msg, data-section keys) is unchanged.
--}}

@php
  $price = (float) $package->price;
  $delivery = (float) setting('delivery.charge', 0);
  $total = $price + $delivery;
  $regular = (float) ($package->regular_price ?? $product->regular_price);
  $img = $product->imageUrl() ?: asset('images/hh/combo.webp');
  $phone = (string) setting('store.phone');
  $tel = preg_replace('/[^\d+]/', '', $phone);
  $wa = preg_replace('/\D/', '', (string) setting('store.whatsapp'));
  $messenger = (string) setting('store.messenger_url');
  $money = fn ($n) => '৳ '.number_format((float) $n, 2);
  $logo = asset('images/psorix-logo.svg');
  $yt = ['lQCJ1CFmtpY', 'mPU4hhvIBnk', 'sN00O873pys', 'wdxkeq0lYmM', 'Q1_7VwlMXcQ', 'caxQchGIop4', 'DX5xse-KZA8', 'ezxMXv4qs2k'];
  $symptoms = [
    ['problem1.webp', 'আঁশের মতো সাদা স্তর'],
    ['problem2.webp', 'থামতে না চাওয়া চুলকানি'],
    ['problem3.webp', 'পোশাকে আস্তর পড়া'],
    ['problem4.webp', 'মোটা চামড়া ওঠা'],
  ];
  // Brand Book ch.6: customer belonging
  $belonging = [
    'অনেক কিছু try করেছি, এটাই শেষ চেষ্টা।',
    'Helmet-এ ঘাম জমে সমস্যা বাড়ে।',
    'মাথা ন্যাড়া করে সারাদিন cap পরে থাকি।',
    'মানুষের সামনে যেতে লজ্জা লাগে।',
  ];
  // Brand Book ch.7 myths + ch.12 disease literacy
  $facts = [
    ['সোরিয়াসিস ছোঁয়াচে।', 'সোরিয়াসিস ছোঁয়াচে নয়। পাশে বসলে বা ছুঁলে ছড়ায় না।'],
    ['খুশকি বাড়তে বাড়তে সোরিয়াসিস হয়।', 'খুশকি সোরিয়াসিসে রূপ নেয় না; দুটো আলাদা অবস্থা।'],
    ['খুশকি মানেই মাথা অপরিষ্কার।', 'এটা পরিষ্কার-অপরিষ্কারের বিষয় নয়, লজ্জারও কিছু নয়।'],
    ['ন্যাড়া করলে চিরতরে সেরে যায়।', 'সোরিয়াসিস দীর্ঘমেয়াদি যত্নের বিষয়; নিয়মিত সঠিক যত্নই আসল।'],
  ];
  $icons = [
    'leaf' => '<path d="M20 3C10 3 4 8 4 15c0 1.8.5 3.4 1.3 4.7L3.6 21.4 5 22.8l1.7-1.7A8 8 0 0 0 11 22c7 0 10-7 9-19zM11 20c-1 0-2-.2-2.8-.6C10 15 13 12 17 10c-4.6 1.2-8 4.3-9.9 8.1A6 6 0 0 1 6 15c0-5 4-9.6 12-10-.1 8.6-2.8 15-7 15z"/>',
    'clock' => '<path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 2a8 8 0 1 1 0 16 8 8 0 0 1 0-16zm-1 3v6l5 3 1-1.7-4-2.4V7z"/>',
    'flask' => '<path d="M9 2h6v2h-1v5.3l5.6 9.7A2 2 0 0 1 17.9 22H6.1a2 2 0 0 1-1.7-3l5.6-9.7V4H9zm3 9.2L8.6 17h6.8z"/>',
    'heart' => '<path d="M12 21l-1.4-1.3C5.4 15 2 12 2 8.4 2 5.4 4.4 3 7.4 3c1.7 0 3.4.8 4.6 2.1A6.2 6.2 0 0 1 16.6 3C19.6 3 22 5.4 22 8.4c0 3.6-3.4 6.6-8.6 11.3z"/>',
    'book' => '<path d="M4 4h7a3 3 0 0 1 3 3v13a2 2 0 0 0-2-2H4zm16 0h-4a3 3 0 0 0-3 3v13a2 2 0 0 1 2-2h5z"/>',
    'phone' => '<path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1z"/>',
    'chat' => '<path d="M4 3h16a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H8l-5 4V5a2 2 0 0 1 2-2zm3 6v2h10V9zm0-3v2h10V6zm0 6v2h6v-2z"/>',
    'coin' => '<path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 15.9V19h-2v-1.1c-1.6-.3-3-1.3-3.1-3h2c.1.9.8 1.5 2.1 1.5 1.4 0 1.7-.7 1.7-1.1 0-.6-.3-1.1-1.9-1.5-1.8-.4-3-1.2-3-2.7 0-1.3 1-2.2 2.2-2.5V7.5h2v1.1c1.4.3 2.2 1.4 2.3 2.6h-2c0-.8-.5-1.4-1.6-1.4s-1.6.5-1.6 1.1c0 .5.4.9 1.9 1.3s3 1 3 2.9c0 1.4-1 2.3-2.4 2.6z"/>',
  ];
  $ico = fn ($k, $s = 24) => '<svg viewBox="0 0 24 24" width="'.$s.'" height="'.$s.'" aria-hidden="true"><g fill="currentColor">'.$icons[$k].'</g></svg>';
  // Brand Book ch.3: four narrative pillars
  $pillars = [
    ['heart', 'দ্রুত স্বস্তির অভিজ্ঞতা', 'অনেক কাস্টমার বলেন, ব্যবহারের পরপরই চুলকানি ও জ্বালাপোড়ায় আরাম পেয়েছেন।'],
    ['clock', 'সহজ দৈনন্দিন যত্ন', 'সারাদিনে প্রায় ৫ মিনিটের রুটিন।'],
    ['leaf', '৪৫টির বেশি প্রাকৃতিক উপাদান', 'নিম, তুলসী, অ্যালোভেরা, আমলকি, মেথি, হলুদসহ ভেষজ ফর্মুলা।'],
    ['flask', 'BCSIR ল্যাবে পরীক্ষিত', 'BSTI অনুমোদিত, স্বচ্ছ উপাদান তালিকা।'],
  ];
  // Brand Book ch.4: product knowledge
  $combo = [
    ['Infection Cleaner', '২০০ মিলি', 'রিঠা, আমলকি, অ্যালোভেরা, ব্রাহ্মী, শিকাকাই, নিমপাতা, তুলসী, হলুদ, পুদিনা…', 'Scalp-এর ময়লা, অতিরিক্ত তেল আর আলগা আস্তর পরিষ্কারে সহায়তা; চুলকানি ও জ্বালাপোড়ার অস্বস্তি কমানো।'],
    ['Infection Healer', '২০০ মিলি', 'আমলকি, মেথি, অ্যালোভেরা, অশ্বগন্ধা, নিম, মেহেদি, থানকুনি, সজনে, টি ট্রি অয়েল…', 'সাদাটে আস্তর ও খুশকি কমাতে সহায়তা, চুলের গোড়ার যত্ন, আরামদায়ক ঘুমে সহায়তা।'],
  ];
  // Brand Book ch.3: support system
  $support = [
    ['book', '২টা যত্নের গাইড ফ্রি', 'নিজের শরীরের যত্ন; সোরিয়াসিস কী, কত প্রকার, কেন হয়, প্রাকৃতিক যত্ন।'],
    ['phone', 'Hair specialist-এর call', '৩ ও ১৫ দিনে আমরাই ফোন করি; আপনিও যেকোনো সময় কল করতে পারেন।'],
    ['chat', 'নিয়মিত খোঁজ নেওয়া', '১০ ও ১৫ দিনে জিজ্ঞেস করি রুটিন ঠিকমতো চলছে কি না।'],
    ['heart', 'আগে আপনার কথা শুনি', 'আগে কষ্টটা শুনি, তারপর পরামর্শ।'],
  ];
  $certs = [
    ['cert1.webp', 'BCSIR এনালাইসিস রিপোর্ট (১)', [['প্রতিষ্ঠান', 'BCSIR ল্যাবরেটরিজ, ঢাকা'], ['নমুনা', 'হেদায়া স্ক্যাল্প টনিক']], 'নমুনাটি নিরাপদ এবং এতে pH ৭.২ পাওয়া গেছে।'],
    ['cert2.webp', 'BCSIR এনালাইসিস রিপোর্ট (২)', [['প্রতিষ্ঠান', 'BCSIR ল্যাবরেটরিজ, ঢাকা'], ['নমুনা', 'হেদায়া ডিপ ক্লেনজিং শ্যাম্পু']], 'নমুনাটি pH ৬.৮, ব্যবহারের জন্য উপযুক্ত।'],
    ['cert3.webp', 'BSTI লাইসেন্স (স্ক্যাল্প রিফিল)', [['লাইসেন্স নম্বর', 'DHK-CM-0000000007410'], ['মেয়াদ', '২০২৬ - ২০২৯ পর্যন্ত']], 'গুণমান নিশ্চিত করার পর প্রদান করা হয়েছে।'],
    ['cert4.webp', 'BSTI লাইসেন্স (স্ক্যাল্প ওয়াশ)', [['লাইসেন্স নম্বর', 'DHK-CM-0000000007410'], ['মেয়াদ', '২০২৬ - ২০২৯ পর্যন্ত']], 'গুণমান নিশ্চিতকরণ সনদ।'],
  ];
  $items = [
    ['Infection Cleaner', '২০০ মিলি'],
    ['Infection Healer', '২০০ মিলি'],
    ['২টা যত্নের গাইড (e-book)', 'ফ্রি'],
    ['Hair specialist-এর call (৩ ও ১৫ দিনে)', 'ফ্রি'],
    ['২৪/৭ ফোন সাপোর্ট', 'ফ্রি'],
  ];
  $check = '<svg viewBox="0 0 20 20" width="20" height="20" aria-hidden="true"><circle cx="10" cy="10" r="10" fill="#21215D"/><path d="M5.5 10.5l3 3 6-6.5" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
  $arrow = '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M13 5l7 7-7 7-1.4-1.4 4.6-4.6H4v-2h12.2l-4.6-4.6z"/></svg>';
@endphp

@section('title', (string) ($product->meta_title ?: 'Psorix — সোরিয়াসিস নিয়ে আর লজ্জা নয়।'))
@section('description', (string) ($product->meta_description ?: 'আপনার সমস্যায় আপনার পাশে, আপনার হারানো আত্মবিশ্বাস ফিরাতে আমরা আছি।'))

@section('head')
<link rel="canonical" href="{{ url('/') }}">
<meta property="og:type" content="product">
<meta property="og:title" content="{{ $product->meta_title ?: 'Psorix — সোরিয়াসিস নিয়ে আর লজ্জা নয়।' }}">
<meta property="og:image" content="{{ $img }}">
<meta property="product:price:amount" content="{{ $price }}">
<meta property="product:price:currency" content="{{ setting('store.currency', 'BDT') }}">
<link rel="preconnect" href="https://i.ytimg.com">
<link rel="dns-prefetch" href="https://www.youtube-nocookie.com">
<link rel="dns-prefetch" href="https://www.youtube.com">
<link rel="preload" as="image" href="https://i.ytimg.com/vi/S1hsY1Xqlfk/hqdefault.jpg" fetchpriority="high">
@endsection

@section('body')
<div class="topbar" id="countdownBar">
  <span class="tb-txt">অফার শেষ হতে বাকি</span>
  <span class="cd" id="countdown" aria-live="off"><b data-cd="h">১২</b><i>ঘ</i><b data-cd="m">০০</b><i>মি</i><b data-cd="s">০০</b><i>সে</i></span>
</div>

<header class="nav">
  <div class="wrap">
    <a class="nav-brand" href="{{ url('/') }}" aria-label="Psorix">
      <img src="{{ $logo }}" alt="Psorix" width="110" height="40">
      <!-- <small>A HEDAAYA <b>BRAND</b></small> -->
    </a>
    <a href="#order" class="nav-cta" data-order-cta="header">অর্ডার করুন</a>
  </div>
</header>

<main>
{{-- ── Hook ──────────────────────────────────────────────────── --}}
<section data-section="hero" class="hero">
  <div class="wrap narrow hero-col">
    <span class="kicker"><i></i>নারী ও পুরুষ সবার জন্য · Scalp Care Combo</span>
    <h1>সোরিয়াসিস নিয়ে আর লজ্জা নয়।</h1>
    <p class="narr">আপনার সমস্যায় আপনার পাশে, আপনার হারানো আত্মবিশ্বাস ফিরাতে আমরা আছি।</p>
    <div class="video-box">
      <button type="button" class="yt" data-yt="S1hsY1Xqlfk" data-title="Hero ভিডিও" aria-label="ভিডিও চালু করুন">
        <img src="https://i.ytimg.com/vi/S1hsY1Xqlfk/hqdefault.jpg" alt="" width="480" height="360" fetchpriority="high">
        <span class="play" aria-hidden="true"></span>
      </button>
    </div>
    <p class="lead"><b>আমরা শুধু প্রোডাক্ট বিক্রি করি না, মানুষকে নিজের শরীরের যত্ন নিতে শেখাই।</b>৪৫টির বেশি প্রাকৃতিক উপাদানে তৈরি, BCSIR ল্যাবে পরীক্ষিত।</p>
    <a href="#order" class="btn-cta" data-order-cta="hero">এখনই অর্ডার করুন {!! $arrow !!}</a>
    <p class="micro">ক্যাশ অন ডেলিভারি · {{ $delivery > 0 ? 'সারা দেশে হোম ডেলিভারি' : 'ফ্রি হোম ডেলিভারি' }} · মানি ব্যাক গ্যারান্টি</p>
  </div>
  <!-- <ol class="journey" aria-label="লজ্জা থেকে আত্মবিশ্বাস">
    <li class="on">লজ্জা</li><li>জাগরণ</li><li>যত্ন</li><li>আত্মবিশ্বাস</li>
  </ol> -->
</section>

{{-- ── ০১ সমস্যা ও সহমর্মিতা ─────────────────────────────────── --}}
<section data-section="symptoms" class="sec">
  <div class="wrap">
    <header class="sh">
      <span class="step"><b>০১</b>এটা তো আমার কথা</span>
      <h2>এই কষ্টগুলো কি <span class="accent">চেনা লাগে?</span></h2>
      <p class="sub">অনেক দিন ধরে কষ্ট পাচ্ছেন, আমরা বুঝি। আপনি একা নন।</p>
    </header>
    <div class="grid4">
      @foreach($symptoms as [$file, $label])
      <figure class="sym">
        <img src="{{ asset('images/hh/'.$file) }}" alt="{{ $label }}" width="300" height="300" loading="lazy" decoding="async">
        <figcaption>{{ $label }}</figcaption>
      </figure>
      @endforeach
    </div>
    <ul class="voices" aria-label="কাস্টমারের কথা">
      @foreach($belonging as $line)<li>"{{ $line }}"</li>@endforeach
    </ul>
    <div class="sec-cta"><a href="#order" class="btn-cta" data-order-cta="symptoms">আর লুকিয়ে থাকা নয় {!! $arrow !!}</a></div>
  </div>
</section>

{{-- ── ০২ জাগরণ: সঠিক তথ্য ────────────────────────────────────── --}}
<section data-section="facts" class="sec haze">
  <div class="wrap narrow">
    <header class="sh">
      <span class="step"><b>০২</b>জাগরণ: সঠিক তথ্য</span>
      <h2>লজ্জা কাটে <span class="accent">জানলে</span></h2>
      <p class="sub">যে ভুল ধারণাগুলো মানুষকে চুপ করিয়ে রাখে</p>
    </header>
    <div class="facts">
      @foreach($facts as [$no, $yes])
      <article class="fact">
        <p class="no"><span>ভুল</span>{{ $no }}</p>
        <p class="yes"><span>সঠিক</span>{{ $yes }}</p>
      </article>
      @endforeach
    </div>
    <p class="fact-note">শুধু shampoo বদলে কেন কাজ হয় না? কারণ দরকার সঠিক যত্নের নিয়মিত রুটিন।</p>
  </div>
</section>

{{-- ── ০৩ যত্ন: সমাধান ───────────────────────────────────────── --}}
<section data-section="efficacy" class="sec" id="product-details">
  <div class="wrap">
    <header class="sh">
      <span class="step"><b>০৩</b>যত্ন: সমাধান</span>
      <h2>Scalp Care Combo: <span class="accent">দুই ধাপের প্রাকৃতিক যত্ন</span></h2>
    </header>
    <ul class="proof">
      <li><b>৪৫+</b><span>প্রাকৃতিক উপাদান</span></li>
      <li><b>৫ মিনিট</b><span>দৈনিক রুটিন</span></li>
      <li><b>BCSIR</b><span>ল্যাবে পরীক্ষিত</span></li>
    </ul>
    <div class="sol">
      <div class="prod-card">
        <img src="{{ $img }}" alt="{{ $product->name }}" width="800" height="800" loading="lazy" decoding="async">
        <div class="prod-meta">
          <b>Psorix Scalp Care Combo</b>
          <span>Cleaner + Healer · মোট ৪০০ মিলি · দাম <em>৳{{ (int) $price }}</em>@if($regular > $price) <s>৳{{ number_format($regular) }}</s>@endif</span>
        </div>
        <a href="#order" class="btn-cta" data-order-cta="efficacy">অর্ডার করুন {!! $arrow !!}</a>
      </div>
      <ul class="benefits">
        @foreach($pillars as [$k, $t, $d])
        <li><span class="bi">{!! $ico($k) !!}</span><div><b>{{ $t }}</b><span>{{ $d }}</span></div></li>
        @endforeach
      </ul>
    </div>
  </div>
</section>

<section data-section="howto" class="sec cream">
  <div class="wrap narrow">
    <header class="sh">
      <span class="step"><b>০৩</b>যত্ন নিতে শিখুন</span>
      <h2>কীভাবে <span class="accent">ব্যবহার করবেন</span></h2>
    </header>
    <ol class="steps">
      @foreach($combo as [$name, $size, $ing, $work])
      <li>
        <span class="sn">{{ bn_digits($loop->iteration) }}</span>
        <div>
          <h3>{{ $name }} <small>{{ $size }}</small></h3>
          <p class="how">{{ $loop->first ? 'গোসলের সময় ভেজা চুলে শ্যাম্পুর মতো ১–২ মিনিট আলতো করে মাখুন, তারপর ধুয়ে ফেলুন।' : 'Cleaner-এর পর চুল শুকালে Healer লাগান।' }}</p>
          <p class="work">{{ $work }}</p>
          <p class="ing"><b>উপাদান:</b> {{ $ing }}</p>
        </div>
      </li>
      @endforeach
    </ol>
    <p class="tip"><b>জেনে রাখুন:</b> ভেষজ ফর্মুলায় ফেনা কম হতে পারে। ১৫–৩০ দিনে দৃশ্যমান পরিবর্তনের আশা করা যায়; ফলাফল ব্যক্তিভেদে ভিন্ন।</p>
  </div>
</section>

<section data-section="certs" class="sec">
  <div class="wrap">
    <header class="sh">
      <span class="step"><b>০৩</b>স্বচ্ছ তথ্য</span>
      <h2>BCSIR ল্যাবে পরীক্ষিত, <span class="accent">BSTI অনুমোদিত</span></h2>
      <p class="sub">ছবিতে চাপ দিয়ে বড় করে দেখুন</p>
    </header>
    <div class="certs" data-lb-group="certs">
      @foreach($certs as [$file, $title, $rows, $text])
      <article class="cert">
        <button type="button" class="shot" data-lb="{{ asset('images/hh/'.$file) }}" aria-label="{{ $title }} বড় করে দেখুন">
          <img src="{{ asset('images/hh/'.$file) }}" alt="{{ $title }}" loading="lazy" decoding="async" width="400" height="560">
        </button>
        <h3>{{ $title }}</h3>
        <dl>@foreach($rows as [$k, $v])<dt>{{ $k }}:</dt><dd>{{ $v }}</dd>@endforeach</dl>
        <p>{{ $text }}</p>
      </article>
      @endforeach
    </div>
    <p class="swipe-hint" aria-hidden="true">← স্লাইড করুন →</p>
    <div class="sec-cta"><a href="#order" class="btn-cta" data-order-cta="certs">ভরসা করে শুরু করুন {!! $arrow !!}</a></div>
  </div>
</section>

{{-- ── ০৪ পাশে থাকা ──────────────────────────────────────────── --}}
<section data-section="support" class="sec haze">
  <div class="wrap">
    <header class="sh">
      <span class="step"><b>০৪</b>পাশে থাকা</span>
      <h2>কেনার পরেও <span class="accent">আমরা পাশে আছি</span></h2>
      <p class="sub">প্রোডাক্টের সাথে পাচ্ছেন জ্ঞান আর সঙ্গ</p>
    </header>
    <ul class="benefits support">
      @foreach($support as [$k, $t, $d])
      <li><span class="bi">{!! $ico($k) !!}</span><div><b>{{ $t }}</b><span>{{ $d }}</span></div></li>
      @endforeach
    </ul>
  </div>
</section>

<section data-section="videos" class="sec dark">
  <div class="wrap">
    <header class="sh">
      <span class="step"><b>০৪</b>বাস্তব অভিজ্ঞতা</span>
      <h2>যারা আবার <span class="accent">মাথা উঁচু করে বাঁচছেন</span></h2>
    </header>
    <div class="vgrid">
      @foreach($yt as $id)
      <button type="button" class="yt" data-yt="{{ $id }}" data-title="রিভিউ ভিডিও {{ $loop->iteration }}" aria-label="রিভিউ ভিডিও চালু করুন">
        <img src="https://i.ytimg.com/vi/{{ $id }}/hqdefault.jpg" alt="" width="480" height="360" loading="lazy" decoding="async">
        <span class="play" aria-hidden="true"></span>
      </button>
      @endforeach
    </div>
    <p class="swipe-hint" aria-hidden="true">← স্লাইড করে আরও ভিডিও দেখুন →</p>
    <div class="sec-cta"><a href="#order" class="btn-cta" data-order-cta="videos">আমিও শুরু করতে চাই {!! $arrow !!}</a></div>
  </div>
</section>

<section data-section="reviews" class="sec">
  <div class="wrap">
    <header class="sh">
      <h2>কাস্টমারদের <span class="accent">নিজের কথা</span></h2>
      <p class="sub">ব্যক্তিগত অভিজ্ঞতা; ফলাফল ব্যক্তিভেদে ভিন্ন হতে পারে।</p>
    </header>
    <div class="hscroll" data-lb-group="reviews">
      @for($i = 1; $i <= 6; $i++)
      <button type="button" class="shot" data-lb="{{ asset('images/hh/review'.$i.'.webp') }}" aria-label="রিভিউ {{ $i }} বড় করে দেখুন">
        <img src="{{ asset('images/hh/review'.$i.'.webp') }}" alt="গ্রাহকের রিভিউ {{ $i }}" loading="lazy" decoding="async" width="320" height="560">
      </button>
      @endfor
    </div>
    <p class="swipe-hint" aria-hidden="true">← স্লাইড করুন · চাপ দিয়ে বড় করে দেখুন →</p>
    <div class="sec-cta"><a href="#order" class="btn-cta" data-order-cta="reviews">আত্মবিশ্বাস ফিরে পেতে চাই {!! $arrow !!}</a></div>
  </div>
</section>

{{-- ── এখনই: অফার ও অর্ডার ───────────────────────────────────── --}}
<section data-section="package" class="sec cream">
  <div class="wrap narrow">
    <header class="sh">
      <span class="step"><b>✓</b>আজই শুরু করুন</span>
      <h2>কম্বো প্যাকেজে <span class="accent">যা যা পাচ্ছেন</span></h2>
    </header>
    <div class="pkg">
      <div class="pkg-head">
        <img src="{{ asset('images/hh/offer-tag.webp') }}" alt="" width="60" height="60" loading="lazy" decoding="async">
        <div><h3>কম্বো প্যাকেজে যা যা পাচ্ছেন</h3><p>প্রোডাক্ট + জ্ঞান + সঙ্গ</p></div>
      </div>
      <ul class="pkg-items">
        @foreach($items as [$name, $val])<li>{!! $check !!}<span>{{ $name }}</span><b>{{ $val }}</b></li>@endforeach
      </ul>
      <div class="pkg-total">
        @if($regular > $price)<p class="was">রেগুলার মূল্য <s>৳ {{ bn_digits(number_format($regular)) }}</s></p>@endif
        <p class="offer">দাম মাত্র <b>৳{{ bn_digits(number_format($price)) }}</b></p>
        <p class="fair">website, ad আর ফোনে একই দাম · লুকানো খরচ নেই</p>
        <a href="#order" class="btn-cta" data-order-cta="package">এখনই অর্ডার করুন {!! $arrow !!}</a>
      </div>
    </div>
    <ul class="trust">
      <li><span class="ti">{!! $ico('coin') !!}</span><b>ক্যাশ অন ডেলিভারি</b><span>হাতে পেয়ে, দেখে পেমেন্ট</span></li>
      <li><span class="ti">{!! $ico('leaf') !!}</span><b>প্রাকৃতিক যত্ন</b><span>৪৫টির বেশি উপাদান</span></li>
      <li><span class="ti"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M12 4a8 8 0 0 1 7.7 6H22l-3.5 4-3.5-4h2.6A6 6 0 1 0 12 18a6 6 0 0 0 4.2-1.7l1.4 1.4A8 8 0 1 1 12 4zm-1 4h2v4.4l3 1.8-1 1.7-4-2.4z"/></svg></span><b>মানি ব্যাক গ্যারান্টি</b><span>নিয়ম মেনে ব্যবহারের পরও পরিবর্তন না হলে</span></li>
      <li><span class="ti">{!! $ico('phone') !!}</span><b>বিক্রির পরেও পাশে</b><span>Specialist-এর call</span></li>
    </ul>
  </div>
</section>

<section data-section="order" class="sec order-sec" id="order">
  <div class="wrap narrow">
    <header class="sh">
      <span class="step"><b>✓</b>শেষ ধাপ</span>
      <h2>অর্ডার করতে <span class="accent">ফর্মটি পূরণ করুন</span></h2>
      <p class="sub">মাত্র ৩টি তথ্য · আমাদের প্রতিনিধি ফোন করে কনফার্ম করবেন</p>
    </header>
    @if($recentOrder)
    <div class="ordered" id="alreadyOrdered" data-clarity-mask="true">
      <div class="ordered-tick" aria-hidden="true">✓</div>
      <h3>আপনি অর্ডার করেছেন!</h3>
      <p>আমাদের প্রতিনিধি শীঘ্রই আপনাকে কল করে অর্ডারটি কনফার্ম করবেন।</p>
      <p class="ordered-no">অর্ডার নম্বর: <b>{{ $recentOrder->order_number }}</b></p>
      <a class="btn-cta" href="{{ route('order.success', $recentOrder) }}">অর্ডারের বিস্তারিত দেখুন</a>
      @if($tel)<p class="ordered-help">কোনো পরিবর্তন করতে চাইলে কল করুন: <a href="tel:{{ $tel }}">{{ $phone }}</a></p>@endif
    </div>
    @else
    @if($tester)<p class="tester-note">Tester mode: no 24-hour limit in this browser.</p>@endif
    <form id="checkoutForm" class="order" novalidate data-clarity-mask="true" autocomplete="on">
      <div class="col">
        <h3>আপনার তথ্য</h3>
        <div class="fld" data-f="name">
          <label for="f_name">আপনার নাম <abbr title="required">*</abbr></label>
          <input id="f_name" name="name" type="text" autocomplete="name" maxlength="120" required aria-describedby="e_name">
          <p class="msg" id="e_name" role="alert"></p>
        </div>
        <div class="fld" data-f="address">
          <label for="f_address">সম্পূর্ণ ঠিকানা <abbr title="required">*</abbr></label>
          <input id="f_address" name="address" type="text" autocomplete="street-address" maxlength="500" required aria-describedby="e_address" placeholder="বাসা/রোড, এলাকা, থানা, জেলা">
          <p class="msg" id="e_address" role="alert"></p>
        </div>
        <div class="fld" data-f="phone">
          <label for="f_phone">মোবাইল নম্বর <abbr title="required">*</abbr></label>
          <input id="f_phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" maxlength="30" required aria-describedby="e_phone" placeholder="01XXXXXXXXX">
          <p class="msg" id="e_phone" role="alert"></p>
        </div>
        <div class="ship">
          <svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M3 5h11v9h1.2a3 3 0 0 1 5.6 0H22v-4.2L19.2 7H16V5h3.8L24 9.2V16h-2.2a3 3 0 0 1-5.6 0H9.8a3 3 0 0 1-5.6 0H1V5h2zm4 9a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zm12 0a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3z"/></svg>
          <span>{{ $delivery > 0 ? 'ডেলিভারি চার্জ '.$money($delivery) : 'সারা বাংলাদেশে ফ্রি ডেলিভারি' }}</span>
        </div>
      </div>
      <div class="col">
        <h3>আপনার অর্ডার</h3>
        <table class="sum">
          <tr><th>পণ্য</th><th>মূল্য</th></tr>
          <tr><td>{{ $product->name }} <b>× 1</b></td><td>{{ $money($price) }}</td></tr>
          <tr><td>সাবটোটাল</td><td>{{ $money($price) }}</td></tr>
          <tr><td>ডেলিভারি</td><td>{{ $delivery > 0 ? $money($delivery) : 'ফ্রি!' }}</td></tr>
          <tr class="tot"><td>সর্বমোট</td><td>{{ $money($total) }}</td></tr>
        </table>
        <div class="paybox">
          <label><input type="radio" checked disabled> ক্যাশ অন ডেলিভারি</label>
          <p>পণ্য হাতে পেয়ে মূল্য পরিশোধ করুন।</p>
        </div>
        <button type="submit" class="place" id="submitBtn">অর্ডার কনফার্ম করুন {{ $money($total) }}</button>
        <p class="secure">🔒 আপনার তথ্য শুধু ডেলিভারি আর সাপোর্টের জন্য ব্যবহার হবে</p>
      </div>
    </form>
    @endif
  </div>
</section>

<section data-section="contact" class="sec contact-sec">
  <div class="wrap narrow center">
    <h2>প্রশ্ন আছে? <span class="accent">সরাসরি কথা বলুন</span></h2>
    <p class="sub">কতদিন ধরে সমস্যা, আগে কী ব্যবহার করেছেন, সব শুনে তারপর পরামর্শ দেব।</p>
    <div class="contact">
      @if($messenger)<a class="c-msg" href="{{ $messenger }}" target="_blank" rel="noopener" data-clarity-event="messenger_click">মেসেঞ্জার</a>@endif
      @if($wa)<a class="c-wa" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" data-clarity-event="whatsapp_click">WhatsApp</a>@endif
      @if($tel)<a class="c-call" href="tel:{{ $tel }}" data-clarity-event="call_click">কল করুন</a>@endif
    </div>
    <p class="doc-note"><b>সতর্কতা:</b> খোলা ক্ষত, রক্তপাত, পুঁজ বা গুরুতর প্রদাহ থাকলে আগে চিকিৎসকের পরামর্শ নিন। প্রাকৃতিক উপাদানেও অ্যালার্জি হতে পারে; অস্বাভাবিক জ্বালাপোড়া হলে ব্যবহার বন্ধ করুন। চলমান চিকিৎসা বন্ধ করবেন না।</p>
    <div class="sec-cta"><a href="#order" class="btn-cta" data-order-cta="contact">এখনই অর্ডার করুন {!! $arrow !!}</a></div>
  </div>
</section>

<section class="signoff" aria-label="Psorix">
  <div class="wrap">
    <p class="so-tag">সোরিয়াসিস নিয়ে আর লজ্জা নয়।</p>
    <p class="so-narr">আমরা বিশ্বাস করি: সঠিক তথ্য, সহজ যত্ন আর পাশে কেউ থাকলে মানুষ আবার মাথা উঁচু করে বাঁচতে পারে।</p>
  </div>
</section>
</main>

<div class="lb" id="lightbox" hidden role="dialog" aria-modal="true" aria-label="ছবি">
  <button type="button" class="lb-x" data-lb-close aria-label="বন্ধ করুন">&times;</button>
  <button type="button" class="lb-nav lb-prev" data-lb-step="-1" aria-label="আগের ছবি">&#8249;</button>
  <img id="lightboxImg" src="" alt="">
  <button type="button" class="lb-nav lb-next" data-lb-step="1" aria-label="পরের ছবি">&#8250;</button>
  <span class="lb-count" id="lightboxCount"></span>
</div>

@unless($recentOrder)
<div class="sticky-order" id="stickyOrder">
  <div class="so-price"><b>{{ $money($total) }}</b>@if($regular > $price)<s>৳ {{ number_format($regular) }}</s>@endif</div>
  <a href="#order" class="so-btn" data-order-cta="sticky" data-goto-form>অর্ডার করুন</a>
</div>
@endunless

<div class="float">
  @if($wa)<a class="f-wa" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" aria-label="WhatsApp" data-clarity-event="whatsapp_float">
    <svg viewBox="0 0 24 24" width="28" height="28" aria-hidden="true"><path fill="#fff" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3z"/></svg>
  </a>@endif
  @if($tel)<a class="f-call" href="tel:{{ $tel }}" aria-label="Call" data-clarity-event="call_float">
    <svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true"><path fill="#fff" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1z"/></svg>
  </a>@endif
</div>
@endsection

@section('scripts')
<script id="hh-config" type="application/json">{!! json_encode(['product' => $productData, 'tracking' => $tracking, 'checkoutUrl' => route('checkout.store')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
<script src="{{ asset('js/tracker.js') }}?v={{ filemtime(public_path('js/tracker.js')) }}" defer></script>
<script src="{{ asset('js/landing.js') }}?v={{ filemtime(public_path('js/landing.js')) }}" defer></script>
@endsection
