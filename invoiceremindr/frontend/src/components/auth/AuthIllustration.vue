<template>
  <div :class="['hidden lg:flex relative bg-gradient-to-br p-12 flex-col justify-between overflow-hidden animate-gradient-shift', widthClass, gradientClasses]">
    <!-- Animated Background -->
    <div class="absolute inset-0 opacity-20">
      <div class="absolute top-20 left-20 w-72 h-72 bg-white rounded-full mix-blend-multiply filter blur-xl blob-float-1"></div>
      <div class="absolute bottom-20 right-20 w-96 h-96 bg-secondary-300 rounded-full mix-blend-multiply filter blur-xl blob-float-2"></div>
      <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-primary-300 rounded-full mix-blend-multiply filter blur-2xl blob-float-3"></div>
    </div>
    
    <div class="relative z-10">
      <!-- Logo -->
      <router-link to="/" class="flex items-center space-x-3 animate-fade-in-down hover:opacity-90 transition-opacity cursor-pointer">
        <div class="w-12 h-12 rounded-xl flex items-center justify-center">
          <img src="/logo-icon.svg?v=5" alt="InvoiceRemindr Logo" class="w-full h-full" />
        </div>
        <span class="text-2xl font-bold text-white">InvoiceRemindr</span>
      </router-link>
    </div>
    
    <div class="relative z-10 space-y-6 animate-fade-in-up">
      <!-- Title -->
      <h1 class="text-4xl lg:text-5xl font-bold text-white leading-tight">
        {{ title }} <br />
        <span :class="titleHighlightClass">{{ titleHighlight }}</span>
      </h1>
      <p class="text-xl text-white/90 max-w-md">
        {{ subtitle }}
      </p>
      
      <!-- Benefits -->
      <div class="space-y-4 pt-8" v-if="benefits.length > 0">
        <div class="flex items-center space-x-3 text-white/90" v-for="benefit in benefits" :key="benefit">
          <div class="flex-shrink-0 w-6 h-6 bg-white/20 rounded-full flex items-center justify-center">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
          </div>
          <span>{{ benefit }}</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  title: {
    type: String,
    default: 'Secure password'
  },
  titleHighlight: {
    type: String,
    default: 'recovery'
  },
  subtitle: {
    type: String,
    default: "Don't worry! We'll help you reset your password and get back to managing your invoices."
  },
  benefits: {
    type: Array,
    default: () => []
  },
  gradientFrom: {
    type: String,
    default: 'from-primary-500'
  },
  gradientVia: {
    type: String,
    default: 'via-primary-600'
  },
  gradientTo: {
    type: String,
    default: 'to-secondary-600'
  },
  titleHighlightColor: {
    type: String,
    default: 'text-secondary-200'
  },
  width: {
    type: String,
    default: '45%'
  }
})

const widthClass = computed(() => {
  return `lg:w-[${props.width}]`
})

const gradientClasses = computed(() => {
  return `${props.gradientFrom} ${props.gradientVia} ${props.gradientTo}`
})

const titleHighlightClass = computed(() => {
  return props.titleHighlightColor
})
</script>

<style scoped>
/* Enhanced gradient background animation */
@keyframes gradient-shift {
  0% {
    background-position: 0% 50%;
  }
  50% {
    background-position: 100% 50%;
  }
  100% {
    background-position: 0% 50%;
  }
}

.animate-gradient-shift {
  background-size: 200% 200%;
  animation: gradient-shift 15s ease infinite;
}

/* Floating blob animations */
@keyframes blob-float-1 {
  0%, 100% {
    transform: translate(0, 0) scale(1);
  }
  33% {
    transform: translate(30px, -30px) scale(1.1);
  }
  66% {
    transform: translate(-20px, 20px) scale(0.9);
  }
}

@keyframes blob-float-2 {
  0%, 100% {
    transform: translate(0, 0) scale(1);
  }
  33% {
    transform: translate(-40px, 30px) scale(0.95);
  }
  66% {
    transform: translate(25px, -25px) scale(1.05);
  }
}

@keyframes blob-float-3 {
  0%, 100% {
    transform: translate(-50%, -50%) scale(1);
  }
  50% {
    transform: translate(-50%, -50%) scale(1.2);
  }
}

.blob-float-1 {
  animation: blob-float-1 20s ease-in-out infinite;
}

.blob-float-2 {
  animation: blob-float-2 25s ease-in-out infinite;
}

.blob-float-3 {
  animation: blob-float-3 18s ease-in-out infinite;
}

/* Slow floating animation */
@keyframes float-slow {
  0%, 100% {
    transform: translateY(0px) rotate(0deg);
  }
  50% {
    transform: translateY(-20px) rotate(5deg);
  }
}

.animate-float-slow {
  animation: float-slow 8s ease-in-out infinite;
}
</style>
