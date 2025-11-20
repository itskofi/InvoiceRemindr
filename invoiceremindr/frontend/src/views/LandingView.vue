<template>
  <div class="min-h-screen bg-neutral-50 dark:bg-dark-900">
    <LandingNavigation />
    <LandingHero />
    <LandingStats />
    <LandingFeatures />
    <LandingPricing />
    <LandingFAQ />
    <LandingCTA />
    <LandingFooter />
  </div>
</template>

<script setup>
import LandingNavigation from '@/components/landing/LandingNavigation.vue'
import LandingHero from '@/components/landing/LandingHero.vue'
import LandingStats from '@/components/landing/LandingStats.vue'
import LandingFeatures from '@/components/landing/LandingFeatures.vue'
import LandingPricing from '@/components/landing/LandingPricing.vue'
import LandingFAQ from '@/components/landing/LandingFAQ.vue'
import LandingCTA from '@/components/landing/LandingCTA.vue'
import LandingFooter from '@/components/landing/LandingFooter.vue'
</script>
