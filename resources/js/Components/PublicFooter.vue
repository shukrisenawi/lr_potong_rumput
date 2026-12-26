<script setup>
import {Sprout} from 'lucide-vue-next';
import WhatsAppButton from './WhatsAppButton.vue';
defineProps({settings:Object});
</script>
<template>
<footer class="footer"><div class="shell footer-inner">
  <div><a class="brand" href="/"><Sprout :size="25"/> {{settings.business_name}}</a><p>Servis potong rumput & pembersihan kawasan.</p></div>
  <div class="footer-links"><a href="/#servis">Servis</a><a href="/#portfolio">Portfolio</a><a href="/#hubungi">Hubungi</a><a href="/admin">Admin</a></div>
  <div class="footer-links"><a v-if="settings.facebook_url" :href="settings.facebook_url" target="_blank" rel="noopener noreferrer">Facebook</a><a v-if="settings.instagram_url" :href="settings.instagram_url" target="_blank" rel="noopener noreferrer">Instagram</a><a v-if="settings.youtube_url" :href="settings.youtube_url" target="_blank" rel="noopener noreferrer">YouTube</a></div>
  <p class="fine-print">© {{ new Date().getFullYear() }} {{settings.business_name}}.</p>
</div></footer>
<div v-if="settings.whatsapp" class="floating-chat"><WhatsAppButton :phone="settings.whatsapp" source="floating" label="WhatsApp sekarang"/></div>
</template>
