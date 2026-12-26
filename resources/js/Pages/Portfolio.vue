<script setup>
import {Head,Link} from '@inertiajs/vue3';
import {ArrowLeft, MapPin, CalendarDays} from 'lucide-vue-next';
import PublicHeader from '../Components/PublicHeader.vue';
import PublicFooter from '../Components/PublicFooter.vue';
import WhatsAppButton from '../Components/WhatsAppButton.vue';
import YouTubeVideo from '../Components/YouTubeVideo.vue';
defineProps({settings:Object,portfolio:Object});
</script>
<template>
<Head :title="portfolio.title+' | '+settings.business_name"><meta head-key="description" name="description" :content="portfolio.description || settings.intro"></Head>
<PublicHeader :settings="settings"/>
<main class="shell section detail">
  <Link class="text-link" href="/#portfolio"><ArrowLeft :size="18"/> Kembali ke portfolio</Link>
  <h1>{{portfolio.title}}</h1>
  <div class="detail-meta"><span v-if="portfolio.location"><MapPin :size="17"/> {{portfolio.location}}</span><span v-if="portfolio.work_date"><CalendarDays :size="17"/> {{portfolio.work_date}}</span><span v-if="portfolio.service">{{portfolio.service.title}}</span></div>
  <div v-if="portfolio.before_url || portfolio.after_url" class="comparison detail-compare"><div v-if="portfolio.before_url"><img :src="portfolio.before_url" alt="Sebelum"><span>Sebelum</span></div><div v-if="portfolio.after_url"><img :src="portfolio.after_url" alt="Selepas"><span>Selepas</span></div></div>
  <p class="description">{{portfolio.description}}</p>
  <div v-if="portfolio.gallery.length" class="gallery"><template v-for="g in portfolio.gallery" :key="g.id"><video v-if="g.is_video" :src="g.url" controls preload="metadata"></video><a v-else :href="g.url" target="_blank" rel="noopener"><img :src="g.url" alt="Gambar hasil kerja" loading="lazy"></a></template></div>
  <div v-if="portfolio.youtube_id" class="detail-video"><h2>Video projek</h2><YouTubeVideo :id="portfolio.youtube_id" :title="portfolio.title"/></div>
  <div class="detail-cta"><h2>Perlukan servis seperti ini?</h2><WhatsAppButton :phone="settings.whatsapp" source="portfolio" :service="portfolio.service?.title" label="Minta sebut harga"/></div>
</main>
<PublicFooter :settings="settings"/>
</template>
