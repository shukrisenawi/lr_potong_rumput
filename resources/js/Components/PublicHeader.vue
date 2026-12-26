<script setup>
import {ref} from 'vue';
import {Menu, X, Sprout} from 'lucide-vue-next';
import WhatsAppButton from './WhatsAppButton.vue';
defineProps({settings:Object}); const open=ref(false);
const links=[['Perkhidmatan','/#servis'],['Hasil kerja','/#portfolio'],['Video','/#video'],['Hubungi','/#hubungi']];
</script>
<template>
<header class="site-header">
  <div class="shell navbar">
    <a class="brand" href="/"><img v-if="settings.logo_url" :src="settings.logo_url" alt=""><span v-else class="brand-symbol"><Sprout :size="25"/></span><span>{{settings.business_name}}</span></a>
    <nav :class="{opened:open}" aria-label="Menu utama"><a v-for="[label,url] in links" :key="url" :href="url" @click="open=false">{{label}}</a></nav>
    <div class="nav-chat"><WhatsAppButton :phone="settings.whatsapp" source="header" label="Hubungi kami"/></div>
    <button class="menu-btn" type="button" :aria-expanded="open" aria-label="Buka menu" @click="open=!open"><X v-if="open"/><Menu v-else/></button>
  </div>
</header>
</template>
