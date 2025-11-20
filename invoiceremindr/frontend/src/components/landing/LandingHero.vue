<template>
  <section class="relative pt-32 pb-20 px-4 sm:px-6 lg:px-8 overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0 opacity-30 dark:opacity-20">
      <div class="absolute top-20 left-10 w-96 h-96 bg-primary-400 rounded-full mix-blend-multiply filter blur-3xl blob-1"></div>
      <div class="absolute bottom-20 right-10 w-96 h-96 bg-secondary-400 rounded-full mix-blend-multiply filter blur-3xl blob-2"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto">
      <div class="text-center animate-fade-in-up">
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-neutral-900 dark:text-neutral-50 mb-6 leading-tight">
          Get Paid Faster with<br />
          <span class="bg-gradient-to-r from-primary-600 via-primary-500 to-secondary-600 bg-clip-text text-transparent">
            Automated Invoice Reminders
          </span>
        </h1>
        <p class="text-xl text-neutral-600 dark:text-neutral-400 mb-8 max-w-3xl mx-auto">
          Trusted by freelancers worldwide to streamline payment collection. InvoiceRemindr automatically sends perfectly-timed reminders to your clients, so you can focus on what matters most.
        </p>
        
        <!-- Product Preview -->
        <div class="mb-10 max-w-4xl mx-auto" data-animate>
          <div class="relative rounded-2xl overflow-hidden shadow-glow-lg border-4 border-primary-400/20 dark:border-primary-600/30 bg-gradient-to-br from-neutral-100 to-neutral-200 dark:from-dark-800 dark:to-dark-900">
            <div class="aspect-video flex items-center justify-center">
              <!-- Placeholder for product screenshot/demo -->
            </div>
          </div>
        </div>
        
        <!-- CTA Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-12">
          <router-link to="/register">
            <Button variant="primary" size="lg" class="min-w-[200px]">
              <template #icon>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
              </template>
              Start Free Trial
            </Button>
          </router-link>
          <router-link to="/login">
            <Button variant="ghost" size="lg" class="min-w-[200px]">
              Sign In
              <template #iconRight>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </template>
            </Button>
          </router-link>
        </div>
      </div>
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
