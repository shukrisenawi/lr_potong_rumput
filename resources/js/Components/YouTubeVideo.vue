<script setup>
import {ref} from 'vue';
import {Play} from 'lucide-vue-next';
defineProps({id:String,title:String}); const playing=ref(false);
</script>
<template>
  <div class="video-frame">
    <iframe v-if="playing" :src="'https://www.youtube-nocookie.com/embed/'+id+'?autoplay=1'" :title="title" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
    <button v-else type="button" class="video-poster" @click="playing=true" :aria-label="'Mainkan '+title">
      <img :src="'https://i.ytimg.com/vi/'+id+'/hqdefault.jpg'" alt="" loading="lazy">
      <span class="play"><Play :size="26" fill="currentColor"/></span>
    </button>
  </div>
</template>
