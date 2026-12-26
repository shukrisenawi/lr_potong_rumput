<script setup>
import {Head,Link} from '@inertiajs/vue3';
import {Images,Video,Leaf,MessageCircle,Plus} from 'lucide-vue-next';
import AdminLayout from '../../Components/AdminLayout.vue';
defineProps({counts:Object,recent:Array,settings:Object});
const metrics=[['portfolio','Portfolio',Images],['videos','Video',Video],['services','Servis',Leaf],['clicks','Klik WhatsApp (30 hari)',MessageCircle]];
</script>
<template>
<Head title="Dashboard admin"/>
<AdminLayout title="Dashboard">
  <div class="admin-heading"><div><h1>Dashboard</h1><p>Urus kandungan {{settings.business_name}}.</p></div><Link class="btn primary" href="/admin/portfolios"><Plus :size="20"/> Tambah portfolio</Link></div>
  <div v-if="!settings.whatsapp" class="alert">Tetapkan nombor WhatsApp di <Link href="/admin/settings">Tetapan website</Link> sebelum menerima tempahan.</div>
  <div class="metric-grid"><article v-for="[key,label,Icon] in metrics" :key="key" class="metric"><component :is="Icon" :size="24"/><span>{{label}}</span><strong>{{counts[key]}}</strong></article></div>
  <section class="admin-card"><h2>Portfolio terbaru</h2><p v-if="!recent.length" class="muted">Belum ada portfolio. Tambah hasil kerja pertama anda.</p><div v-for="p in recent" :key="p.id" class="record-line"><strong>{{p.title}}</strong><span :class="['status',p.published?'published':'draft']">{{p.published?'Diterbitkan':'Draf'}}</span></div><Link class="text-link" href="/admin/portfolios">Urus portfolio →</Link></section>
</AdminLayout>
</template>
