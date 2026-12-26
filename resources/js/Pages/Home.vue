<script setup>
import {Head, Link, useForm, usePage} from '@inertiajs/vue3';
import {ArrowRight, MapPin, Check, Sprout, House, Trees, Scissors, CalendarDays, Image as ImageIcon, Play, ChevronDown, MessageCircle} from 'lucide-vue-next';
import PublicHeader from '../Components/PublicHeader.vue';
import PublicFooter from '../Components/PublicFooter.vue';
import WhatsAppButton from '../Components/WhatsAppButton.vue';
import YouTubeVideo from '../Components/YouTubeVideo.vue';
const props=defineProps({settings:Object,services:Array,portfolios:Array,videos:Array,areas:Array,testimonials:Array});
const form=useForm({name:'',location:'',service:'',size:'Tidak pasti',date:'',source:'form'});
const icons=[House,Scissors,Trees,Sprout,CalendarDays];
function serviceImage(service){return service.image_url || (/bersih|semak|lalang/i.test(service.title)?'/lawn2.jpg':'/fs250-service.webp');}
function selectService(title){form.service=title; document.getElementById('hubungi').scrollIntoView({behavior:'smooth'});}
function submit(){form.post('/whatsapp',{preserveScroll:true});}
function thumb(p){return p.after_url || p.before_url || p.gallery.find(x=>!x.is_video)?.url;}
const page=usePage();
</script>
<template>
<Head :title="settings.seo_title || settings.business_name+' | Servis Potong Rumput'"><meta head-key="description" name="description" :content="settings.seo_description || settings.intro"></Head>
<PublicHeader :settings="settings"/>
<main>
<section class="hero">
  <div class="shell hero-grid">
    <div class="hero-copy">
      <div class="location"><MapPin :size="16"/> {{ areas.length ? areas.slice(0,2).map(x=>x.name).join(' · ') : 'Semak kawasan servis' }}</div>
      <h1>{{settings.tagline}}</h1>
      <p>{{settings.intro}}</p>
      <div class="hero-actions"><WhatsAppButton :phone="settings.whatsapp" label="Dapatkan sebut harga"/><a class="btn secondary" href="#servis">Lihat servis <ArrowRight :size="18"/></a></div>
      <div class="hero-details"><span><Check :size="17"/> Harga ikut keadaan kawasan</span><span><Check :size="17"/> Tempahan melalui WhatsApp</span></div>
    </div>
    <div class="hero-visual"><picture v-if="!settings.hero_image"><source media="(max-width:640px)" :srcset="'/fs250-mobile.webp'"><img :src="'/fs250.webp'" alt="Mesin rumput STIHL FS 250" fetchpriority="high"></picture><img v-else :src="settings.hero_url" alt="Perkhidmatan potong rumput" fetchpriority="high"><div class="hero-image-label"><Sprout :size="22"/><span><strong>Potong rumput & kemasan laman</strong><small>{{settings.business_name}}</small></span></div></div>
  </div>
</section>
<section id="servis" class="section shell">
  <div class="section-heading"><div><p class="eyebrow">Perkhidmatan</p><h2>Kerja apa yang anda perlukan?</h2></div><p>Pilih servis dan dapatkan anggaran mengikut lokasi serta keadaan kawasan.</p></div>
  <div v-if="services.length" class="service-grid">
    <article class="service-card" v-for="(s,i) in services" :key="s.id">
      <img :src="serviceImage(s)" :alt="s.title" loading="lazy" class="service-photo">
      <div class="service-content"><span class="service-icon"><component :is="icons[i%icons.length]" :size="22"/></span><h3>{{s.title}}</h3><p>{{s.description}}</p><strong v-if="s.starting_price" class="price">Dari RM{{s.starting_price}}</strong><button class="text-link" @click="selectService(s.title)">Minta sebut harga <ArrowRight :size="17"/></button></div>
    </article>
  </div><p v-else class="empty">Senarai servis akan dikemas kini.</p>
</section>
<section id="portfolio" class="section tint">
 <div class="shell"><div class="section-heading"><div><p class="eyebrow">Portfolio</p><h2>Hasil kerja kami</h2></div><p>Lihat gambar kawasan sebelum dan selepas kerja dijalankan.</p></div>
  <div v-if="portfolios.length" class="portfolio-grid">
    <Link v-for="p in portfolios" :key="p.id" :href="'/portfolio/'+p.slug" class="portfolio-card">
      <div v-if="p.before_url && p.after_url" class="comparison"><div><img :src="p.before_url" alt="Sebelum" loading="lazy"><span>Sebelum</span></div><div><img :src="p.after_url" alt="Selepas" loading="lazy"><span>Selepas</span></div></div>
      <img v-else-if="thumb(p)" :src="thumb(p)" alt="" loading="lazy" class="portfolio-photo">
      <div v-else class="portfolio-placeholder"><Play v-if="p.youtube_id || p.gallery.some(x=>x.is_video)" :size="36"/><ImageIcon v-else :size="32"/></div>
      <div class="portfolio-content"><small v-if="p.location"><MapPin :size="14"/> {{p.location}}</small><h3>{{p.title}}</h3><span class="text-link">Lihat projek <ArrowRight :size="16"/></span></div>
    </Link>
  </div>
  <div v-else class="empty"><ImageIcon :size="32"/><strong>Portfolio akan dikemas kini.</strong><span>Hubungi kami untuk maklumat lanjut.</span></div>
 </div>
</section>
<section id="video" class="section shell">
  <div class="section-heading"><div><p class="eyebrow">Video</p><h2>Lihat kami bekerja</h2></div></div>
  <div v-if="videos.length" class="video-grid"><article v-for="v in videos" :key="v.id" class="video-card"><YouTubeVideo :id="v.youtube_id" :title="v.title"/><h3>{{v.title}}</h3><p>{{v.description}}</p></article></div>
  <div v-else class="empty"><Play :size="30"/><strong>Video baharu akan dimuat naik.</strong></div>
</section>
<section v-if="testimonials.length" class="section tint"><div class="shell"><div class="section-heading"><h2>Kata pelanggan</h2></div><div class="cards-grid"><article class="quote-card" v-for="t in testimonials" :key="t.id"><p>“{{t.quote}}”</p><strong>{{t.name}}</strong><small>{{t.location}}</small></article></div></div></section>
<section id="hubungi" class="section contact-section">
  <div class="shell contact-grid">
    <div class="contact-copy"><p class="eyebrow">Tempahan</p><h2>Jom kemaskan laman anda.</h2><p>Isi maklumat ringkas. Kami akan sambung perbualan di WhatsApp untuk mengesahkan harga dan jadual.</p>
      <h3>Kawasan servis</h3><div v-if="areas.length" class="area-list"><span v-for="a in areas" :key="a.id"><MapPin :size="17"/> {{a.name}}</span></div><p v-else>Hubungi kami untuk semakan lokasi.</p>
      <details><summary>Bagaimana harga dikira?</summary>Harga bergantung pada keluasan, ketinggian rumput dan jenis kerja.</details><details><summary>Boleh buat tempahan berkala?</summary>Hubungi kami untuk bincang jadual yang sesuai.</details>
    </div>
    <form class="quote-form" @submit.prevent="submit">
      <h3>Tempah melalui WhatsApp</h3><div v-if="page.props.flash.error" class="alert">{{page.props.flash.error}}</div>
      <label>Nama<input v-model="form.name" placeholder="Nama anda" maxlength="100"></label><small class="error">{{form.errors.name}}</small>
      <label>Lokasi kerja<input v-model="form.location" required placeholder="Contoh: Batu 5, Sik" maxlength="200"></label><small class="error">{{form.errors.location}}</small>
      <label>Jenis perkhidmatan<select v-model="form.service" required><option value="" disabled>Pilih servis</option><option v-for="s in services" :key="s.id">{{s.title}}</option><option>Lain-lain</option></select></label><small class="error">{{form.errors.service}}</small>
      <div class="form-row"><label>Keluasan<select v-model="form.size"><option>Tidak pasti</option><option>Kecil</option><option>Sederhana</option><option>Luas</option></select></label><label>Tarikh pilihan<input v-model="form.date" type="date"></label></div><small class="error">{{form.errors.date}}</small>
      <button class="btn chat full" :disabled="form.processing || !settings.whatsapp" type="submit"><MessageCircle :size="20"/> {{settings.whatsapp?'Hantar ke WhatsApp':'WhatsApp belum ditetapkan'}}</button>
      <small class="muted">Maklumat dihantar ke WhatsApp. Kami tidak menyimpan nama dan lokasi dalam pangkalan data website.</small>
    </form>
  </div>
</section>
</main>
<PublicFooter :settings="settings"/>
</template>
