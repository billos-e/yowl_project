<script setup>
import { ref, watch } from "vue";
import { useReportStore } from "../../stores/Report.js";

const props = defineProps({
  id: {
    type: Number,
    required: true,
  },
});

const store = useReportStore();

const hasReported = ref(false);


const checkReportStatus = async () => {
  if (!props.id) return;

    hasReported.value = await store.hasReported(props.id);

};

watch(
    () => props.id,
    () => {
      checkReportStatus();
    },
    { immediate: true }
);


const handleReport = async () => {
  hasReported.value = true;

  await store.reportAvis(props.id);

};
</script>

<template>
  <div>
    <!-- Bouton Signaler ou message déjà signalé -->
    <button v-if="!hasReported" @click="handleReport" class="bg-red-600 text-white p-2 rounded">
      Signaler
    </button>

    <p v-else class="text-red-500 font-bold">
      Vous avez  signalé cet avis
    </p>

  </div>
</template>
