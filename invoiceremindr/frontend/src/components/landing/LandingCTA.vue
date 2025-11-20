<template>
  <section class="py-20 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-primary-500 via-primary-600 to-secondary-600 relative overflow-hidden animate-gradient">
    <!-- Animated Background -->
    <div class="absolute inset-0 opacity-20">
      <div class="absolute top-10 left-10 w-72 h-72 bg-white rounded-full mix-blend-multiply filter blur-3xl blob-1"></div>
      <div class="absolute bottom-10 right-10 w-72 h-72 bg-secondary-300 rounded-full mix-blend-multiply filter blur-3xl blob-2"></div>
    </div>
    
    <div class="max-w-4xl mx-auto text-center relative z-10" data-animate>
      <h2 class="text-3xl lg:text-4xl font-bold text-white mb-6">
        Ready to get paid faster?
      </h2>
      <p class="text-xl text-white/90 mb-10 max-w-2xl mx-auto">
        Join freelancers and small businesses using InvoiceRemindr to automate their payment collection. Start your free 30-day trial today.
      </p>
      
      <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
        <router-link to="/register">
          <Button variant="secondary" size="lg" class="min-w-[200px] bg-white text-primary-600 hover:bg-neutral-50">
            <template #icon>
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
              </svg>
            </template>
            Start Free Trial
          </Button>
        </router-link>
        <router-link to="/login">
          <Button variant="ghost" size="lg" class="min-w-[200px] text-white border-2 border-white/30 hover:bg-white/10">
            Sign In
          </Button>
        </router-link>
      </div>
      
      <p class="text-white/80 text-sm mt-6">No credit card required • Cancel anytime</p>
    </div>
  </section>
</template>

<script setup>
import Button from '@/components/ui/Button.vue'
</script>

<style scoped>
.blob-1 {
  animation: blob 7s infinite;
}
.blob-2 {
  animation: blob 7s infinite reverse;
}

@keyframes blob {
  0% { transform: translate(0px, 0px) scale(1); }
  33% { transform: translate(30px, -50px) scale(1.1); }
  66% { transform: translate(-20px, 20px) scale(0.9); }
  100% { transform: translate(0px, 0px) scale(1); }
}
</style>
