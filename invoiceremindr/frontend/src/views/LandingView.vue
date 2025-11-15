<template>
  <div class="min-h-screen bg-neutral-50 dark:bg-dark-900">
    <!-- Navigation Bar -->
    <nav 
      class="fixed top-0 w-full backdrop-blur-md z-50 transition-all duration-300"
      :class="isScrolled ? 'bg-white/95 dark:bg-dark-800/95 shadow-soft-lg border-b border-neutral-200 dark:border-dark-700' : 'bg-white/80 dark:bg-dark-800/80 border-b border-transparent'">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <!-- Logo -->
          <router-link to="/" class="flex items-center space-x-3 hover:opacity-90 transition-opacity cursor-pointer">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center">
              <img src="/logo-icon.svg" alt="InvoiceRemindr Logo" class="w-full h-full" />
            </div>
            <span class="text-xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent">
              InvoiceRemindr
            </span>
          </router-link>
          
          <!-- Navigation Links -->
          <div class="hidden md:flex items-center space-x-8">
            <a href="#features" class="text-neutral-600 dark:text-neutral-300 hover:text-primary-600 dark:hover:text-primary-400 transition-colors font-medium">Features</a>
            <a href="#pricing" class="text-neutral-600 dark:text-neutral-300 hover:text-primary-600 dark:hover:text-primary-400 transition-colors font-medium">Pricing</a>
            <ThemeToggle />
            <router-link to="/login">
              <Button variant="ghost" size="md">Sign In</Button>
            </router-link>
            <router-link to="/register">
              <Button variant="primary" size="md">Start Free Trial</Button>
            </router-link>
          </div>
          
          <!-- Mobile Menu Button -->
          <div class="flex md:hidden items-center space-x-2">
            <ThemeToggle />
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 rounded-lg text-neutral-600 dark:text-neutral-300 hover:bg-neutral-100 dark:hover:bg-dark-700">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
              </svg>
            </button>
          </div>
        </div>
        
        <!-- Mobile Menu -->
        <Transition name="slide-down">
          <div v-if="mobileMenuOpen" class="md:hidden py-4 space-y-3 border-t border-neutral-200 dark:border-dark-700">
            <a href="#features" @click="mobileMenuOpen = false" class="block px-4 py-2 text-neutral-600 dark:text-neutral-300 hover:bg-neutral-100 dark:hover:bg-dark-700 rounded-lg">Features</a>
            <a href="#pricing" @click="mobileMenuOpen = false" class="block px-4 py-2 text-neutral-600 dark:text-neutral-300 hover:bg-neutral-100 dark:hover:bg-dark-700 rounded-lg">Pricing</a>
            <router-link to="/login" class="block px-4 py-2 text-neutral-600 dark:text-neutral-300 hover:bg-neutral-100 dark:hover:bg-dark-700 rounded-lg">Sign In</router-link>
            <router-link to="/register" class="block">
              <Button variant="primary" size="md" full-width>Start Free Trial</Button>
            </router-link>
          </div>
        </Transition>
      </div>
    </nav>
    
    <!-- Hero Section -->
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
          
          <!-- Trust Indicators 
          <div class="flex flex-wrap items-center justify-center gap-8 text-sm text-neutral-500 dark:text-neutral-400">
            <div class="flex items-center space-x-2">
              <svg class="w-5 h-5 text-success-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
              </svg>
              <span>30-day free trial</span>
            </div>
            <div class="flex items-center space-x-2">
              <svg class="w-5 h-5 text-success-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
              </svg>
              <span>No credit card required</span>
            </div>
            <div class="flex items-center space-x-2">
              <svg class="w-5 h-5 text-success-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
              </svg>
              <span>Cancel anytime</span>
            </div>
          </div>
          -->
        </div>
      </div>
    </section>
    
    <!-- Stats Section -->
    <section class="py-12 px-4 sm:px-6 lg:px-8 bg-white dark:bg-dark-800 border-y border-neutral-200 dark:border-dark-700" data-stats>
      <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
          <div class="text-center group cursor-default" data-animate>
            <div class="text-3xl lg:text-4xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent mb-2 transform group-hover:scale-110 transition-transform duration-300">
              {{ stats.invoices.current.toLocaleString() }}{{ stats.invoices.suffix }}
            </div>
            <div class="text-sm text-neutral-600 dark:text-neutral-400">Invoices Processed</div>
          </div>
          <div class="text-center group cursor-default" data-animate>
            <div class="text-3xl lg:text-4xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent mb-2 transform group-hover:scale-110 transition-transform duration-300">
              {{ stats.payments.current }}{{ stats.payments.suffix }}
            </div>
            <div class="text-sm text-neutral-600 dark:text-neutral-400">On-Time Payments</div>
          </div>
          <div class="text-center group cursor-default" data-animate>
            <div class="text-3xl lg:text-4xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent mb-2 transform group-hover:scale-110 transition-transform duration-300">
              {{ stats.users.current.toLocaleString() }}{{ stats.users.suffix }}
            </div>
            <div class="text-sm text-neutral-600 dark:text-neutral-400">Active Users</div>
          </div>
          <div class="text-center group cursor-default" data-animate>
            <div class="text-3xl lg:text-4xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent mb-2 transform group-hover:scale-110 transition-transform duration-300">
              {{ stats.faster.current }}{{ stats.faster.suffix }}
            </div>
            <div class="text-sm text-neutral-600 dark:text-neutral-400">Faster Payments</div>
          </div>
        </div>
      </div>
    </section>
    
    <!-- Product Features Section -->
    <section id="features" class="py-20 px-4 sm:px-6 lg:px-8">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16" data-animate>
          <h2 class="text-3xl lg:text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-4">
            Everything you need to get paid on time
          </h2>
          <p class="text-lg text-neutral-600 dark:text-neutral-400 max-w-2xl mx-auto">
            Powerful features designed to automate your payment collection process and save you hours every week.
          </p>
        </div>

        <!-- Feature 1: Invoice Management - Image Left -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-24" data-animate>
          <div class="order-2 lg:order-1">
            <div class="relative rounded-2xl overflow-hidden shadow-glow-lg border border-neutral-200 dark:border-dark-700 bg-gradient-to-br from-neutral-50 to-neutral-100 dark:from-dark-800 dark:to-dark-900">
              <div class="aspect-[4/3] flex items-center justify-center p-8">
                <div class="w-full h-full bg-white dark:bg-dark-800 rounded-lg shadow-lg p-6 flex items-center justify-center border border-neutral-200 dark:border-dark-700">
                  <svg class="w-24 h-24 text-primary-500 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                  </svg>
                </div>
              </div>
            </div>
          </div>
          <div class="order-1 lg:order-2" data-animate>
            <div class="inline-block px-4 py-2 bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400 rounded-full text-sm font-semibold mb-4">
              Invoice Management
            </div>
            <h3 class="text-3xl font-bold text-neutral-900 dark:text-neutral-50 mb-4">
              Zentrale Rechnungsverwaltung
            </h3>
            <p class="text-lg text-neutral-600 dark:text-neutral-400 mb-6">
              Fügen Sie Ihre Rechnungen hinzu, weisen Sie sie Ihren Kunden zu und behalten Sie den Überblick über alle offenen Zahlungen an einem zentralen Ort.
            </p>
            <ul class="space-y-3">
              <li class="flex items-start">
                <svg class="w-6 h-6 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-700 dark:text-neutral-300">Rechnungen schnell und einfach hinzufügen</span>
              </li>
              <li class="flex items-start">
                <svg class="w-6 h-6 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-700 dark:text-neutral-300">Kunden-Zuordnung für bessere Organisation</span>
              </li>
              <li class="flex items-start">
                <svg class="w-6 h-6 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-700 dark:text-neutral-300">Übersichtliche Darstellung aller Zahlungsstatus</span>
              </li>
            </ul>
          </div>
        </div>

        <!-- Feature 2: Schedule Management - Image Right -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-24" data-animate>
          <div data-animate>
            <div class="inline-block px-4 py-2 bg-secondary-100 dark:bg-secondary-900/30 text-secondary-600 dark:text-secondary-400 rounded-full text-sm font-semibold mb-4">
              Smart Scheduling
            </div>
            <h3 class="text-3xl font-bold text-neutral-900 dark:text-neutral-50 mb-4">
              Flexible Erinnerungs-Zeitpläne
            </h3>
            <p class="text-lg text-neutral-600 dark:text-neutral-400 mb-6">
              Erstellen Sie individuelle Reminder-Schedules und weisen Sie diese Ihren Rechnungen zu. Definieren Sie genau, wann und wie oft Ihre Kunden erinnert werden sollen.
            </p>
            <ul class="space-y-3">
              <li class="flex items-start">
                <svg class="w-6 h-6 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-700 dark:text-neutral-300">Mehrere Zeitpläne für verschiedene Szenarien</span>
              </li>
              <li class="flex items-start">
                <svg class="w-6 h-6 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-700 dark:text-neutral-300">Automatische Zuordnung zu Rechnungen</span>
              </li>
              <li class="flex items-start">
                <svg class="w-6 h-6 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-700 dark:text-neutral-300">Zeitgesteuerte Erinnerungen vor und nach Fälligkeit</span>
              </li>
            </ul>
          </div>
          <div>
            <div class="relative rounded-2xl overflow-hidden shadow-glow-lg border border-neutral-200 dark:border-dark-700 bg-gradient-to-br from-neutral-50 to-neutral-100 dark:from-dark-800 dark:to-dark-900">
              <div class="aspect-[4/3] flex items-center justify-center p-8">
                <div class="w-full h-full bg-white dark:bg-dark-800 rounded-lg shadow-lg p-6 flex items-center justify-center border border-neutral-200 dark:border-dark-700">
                  <svg class="w-24 h-24 text-secondary-500 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Feature 3: Email Configuration - Image Left -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-24" data-animate>
          <div class="order-2 lg:order-1">
            <div class="relative rounded-2xl overflow-hidden shadow-glow-lg border border-neutral-200 dark:border-dark-700 bg-gradient-to-br from-neutral-50 to-neutral-100 dark:from-dark-800 dark:to-dark-900">
              <div class="aspect-[4/3] flex items-center justify-center p-8">
                <div class="w-full h-full bg-white dark:bg-dark-800 rounded-lg shadow-lg p-6 flex items-center justify-center border border-neutral-200 dark:border-dark-700">
                  <svg class="w-24 h-24 text-success-500 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                </div>
              </div>
            </div>
          </div>
          <div class="order-1 lg:order-2" data-animate>
            <div class="inline-block px-4 py-2 bg-success-100 dark:bg-success-900/30 text-success-600 dark:text-success-400 rounded-full text-sm font-semibold mb-4">
              Email Setup
            </div>
            <h3 class="text-3xl font-bold text-neutral-900 dark:text-neutral-50 mb-4">
              Eigene E-Mail-Konfiguration
            </h3>
            <p class="text-lg text-neutral-600 dark:text-neutral-400 mb-6">
              Nutzen Sie Ihre eigenen SMTP-Credentials für maximale Kontrolle und Zustellbarkeit. Alle E-Mails werden von Ihrer eigenen Domain versendet.
            </p>
            <ul class="space-y-3">
              <li class="flex items-start">
                <svg class="w-6 h-6 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-700 dark:text-neutral-300">SMTP-Einstellungen einfach hinterlegen</span>
              </li>
              <li class="flex items-start">
                <svg class="w-6 h-6 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-700 dark:text-neutral-300">Unterstützung für Gmail, Outlook, Mailgun & mehr</span>
              </li>
              <li class="flex items-start">
                <svg class="w-6 h-6 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-700 dark:text-neutral-300">Sichere Verschlüsselung Ihrer Zugangsdaten</span>
              </li>
            </ul>
          </div>
        </div>

        <!-- Feature 4: Test Emails - Image Right -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-24" data-animate>
          <div data-animate>
            <div class="inline-block px-4 py-2 bg-warning-100 dark:bg-warning-900/30 text-warning-600 dark:text-warning-400 rounded-full text-sm font-semibold mb-4">
              Testing
            </div>
            <h3 class="text-3xl font-bold text-neutral-900 dark:text-neutral-50 mb-4">
              Test-E-Mails verschicken
            </h3>
            <p class="text-lg text-neutral-600 dark:text-neutral-400 mb-6">
              Testen Sie Ihre E-Mail-Einstellungen und Templates, bevor Sie echte Erinnerungen versenden. Senden Sie Test-E-Mails an sich selbst und überprüfen Sie das Ergebnis.
            </p>
            <ul class="space-y-3">
              <li class="flex items-start">
                <svg class="w-6 h-6 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-700 dark:text-neutral-300">Sofortige Test-E-Mails an eigene Adresse</span>
              </li>
              <li class="flex items-start">
                <svg class="w-6 h-6 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-700 dark:text-neutral-300">Prüfung der E-Mail-Zustellung</span>
              </li>
              <li class="flex items-start">
                <svg class="w-6 h-6 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-700 dark:text-neutral-300">Vorschau der formatierten E-Mails</span>
              </li>
            </ul>
          </div>
          <div>
            <div class="relative rounded-2xl overflow-hidden shadow-glow-lg border border-neutral-200 dark:border-dark-700 bg-gradient-to-br from-neutral-50 to-neutral-100 dark:from-dark-800 dark:to-dark-900">
              <div class="aspect-[4/3] flex items-center justify-center p-8">
                <div class="w-full h-full bg-white dark:bg-dark-800 rounded-lg shadow-lg p-6 flex items-center justify-center border border-neutral-200 dark:border-dark-700">
                  <svg class="w-24 h-24 text-warning-500 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                  </svg>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Feature 5: Email Templates - Image Left -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-24" data-animate>
          <div class="order-2 lg:order-1">
            <div class="relative rounded-2xl overflow-hidden shadow-glow-lg border border-neutral-200 dark:border-dark-700 bg-gradient-to-br from-neutral-50 to-neutral-100 dark:from-dark-800 dark:to-dark-900">
              <div class="aspect-[4/3] flex items-center justify-center p-8">
                <div class="w-full h-full bg-white dark:bg-dark-800 rounded-lg shadow-lg p-6 flex items-center justify-center border border-neutral-200 dark:border-dark-700">
                  <svg class="w-24 h-24 text-danger-500 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </div>
              </div>
            </div>
          </div>
          <div class="order-1 lg:order-2" data-animate>
            <div class="inline-block px-4 py-2 bg-danger-100 dark:bg-danger-900/30 text-danger-600 dark:text-danger-400 rounded-full text-sm font-semibold mb-4">
              Customization
            </div>
            <h3 class="text-3xl font-bold text-neutral-900 dark:text-neutral-50 mb-4">
              Personalisierte E-Mail-Templates
            </h3>
            <p class="text-lg text-neutral-600 dark:text-neutral-400 mb-6">
              Gestalten Sie Ihre E-Mail-Vorlagen individuell mit dynamischen Variablen. Passen Sie Ton, Stil und Inhalt perfekt an Ihre Marke und Kundenbeziehung an.
            </p>
            <ul class="space-y-3">
              <li class="flex items-start">
                <svg class="w-6 h-6 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-700 dark:text-neutral-300">Dynamische Platzhalter für personalisierte Ansprache</span>
              </li>
              <li class="flex items-start">
                <svg class="w-6 h-6 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-700 dark:text-neutral-300">Verschiedene Templates für unterschiedliche Szenarien</span>
              </li>
              <li class="flex items-start">
                <svg class="w-6 h-6 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-700 dark:text-neutral-300">Live-Vorschau beim Bearbeiten</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>
    
    <!-- Pricing Section -->
    <section id="pricing" class="py-20 px-4 sm:px-6 lg:px-8 bg-neutral-100 dark:bg-dark-950">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16" data-animate>
          <h2 class="text-3xl lg:text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-4">
            Simple, transparent pricing
          </h2>
          <p class="text-lg text-neutral-600 dark:text-neutral-400 max-w-2xl mx-auto">
            Choose the plan that's right for your business. All plans include a 30-day free trial.
          </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
          <!-- Starter Plan -->
          <div class="standard-plan-container" data-animate>
          <Card shadow="soft-lg" class="pricing-card">
            <div class="mb-6">
              <h3 class="text-2xl font-bold text-neutral-900 dark:text-neutral-50 mb-2">Starter</h3>
              <div class="flex items-baseline">
                <span class="text-4xl font-bold text-neutral-900 dark:text-neutral-50">$19</span>
                <span class="text-neutral-600 dark:text-neutral-400 ml-2">/month</span>
              </div>
            </div>
            
            <ul class="space-y-4 mb-8"> 
              <li class="flex items-start">
                <svg class="w-5 h-5 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-600 dark:text-neutral-400">100 invoices per month</span>
              </li>
              <!--
              <li class="flex items-start">
                <svg class="w-5 h-5 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-600 dark:text-neutral-400">2 reminder schedules</span>
              </li>
              <li class="flex items-start">
                <svg class="w-5 h-5 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-600 dark:text-neutral-400">Email support</span>
              </li>
              <li class="flex items-start">
                <svg class="w-5 h-5 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-600 dark:text-neutral-400">Basic templates</span>
              </li> -->
            </ul>
            
            <router-link to="/register">
              <Button variant="primary" size="lg" full-width>Start Free Trial</Button>
            </router-link>
          </Card>
          </div>
          
          <!-- Pro Plan (Popular) -->
          <div class="relative pt-6 popular-plan-container" data-animate>
            
            <div class="absolute top-0 left-1/2 transform -translate-x-1/2 px-6 py-2.5 bg-gradient-to-r from-primary-500 to-secondary-600 text-white text-base font-bold rounded-full z-10 badge-glow">
              Most Popular
            </div>
            <Card shadow="soft-xl" class="pricing-card border-2 border-primary-400 dark:border-primary-600">
            
            <div class="mb-6">
              <h3 class="text-2xl font-bold text-neutral-900 dark:text-neutral-50 mb-2">Pro</h3>
              <div class="flex items-baseline">
                <span class="text-4xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent">$49</span>
                <span class="text-neutral-600 dark:text-neutral-400 ml-2">/month</span>
              </div>
            </div>
            <ul class="space-y-4 mb-8">
              <li class="flex items-start">
                <svg class="w-5 h-5 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-600 dark:text-neutral-400"><strong>Unlimited</strong> invoices</span>
              </li>
              <!--
              <li class="flex items-start">
                <svg class="w-5 h-5 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-600 dark:text-neutral-400"><strong>Unlimited</strong> reminder schedules</span>
              </li>
              <li class="flex items-start">
                <svg class="w-5 h-5 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-600 dark:text-neutral-400">Priority support</span>
              </li>
              <li class="flex items-start">
                <svg class="w-5 h-5 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-600 dark:text-neutral-400">Custom templates</span>
              </li>
              <li class="flex items-start">
                <svg class="w-5 h-5 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-600 dark:text-neutral-400">CSV import</span>
              </li>
              <li class="flex items-start">
                <svg class="w-5 h-5 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-600 dark:text-neutral-400">Analytics dashboard</span>
              </li>
              -->
            </ul>
            
            <router-link to="/register">
              <Button variant="primary" size="lg" full-width>Start Free Trial</Button>
            </router-link>
          </Card>
          </div>
          
          <!-- Enterprise Plan 
          <div class="standard-plan-container" data-animate>
          <Card shadow="soft-lg" class="pricing-card">
            <div class="mb-6">
              <h3 class="text-2xl font-bold text-neutral-900 dark:text-neutral-50 mb-2">Enterprise</h3>
              <div class="flex items-baseline">
                <span class="text-4xl font-bold text-neutral-900 dark:text-neutral-50">$99</span>
                <span class="text-neutral-600 dark:text-neutral-400 ml-2">/month</span>
              </div>
            </div>
            
            <ul class="space-y-4 mb-8">
              <li class="flex items-start">
                <svg class="w-5 h-5 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-600 dark:text-neutral-400"><strong>Everything in Pro</strong></span>
              </li>
              <li class="flex items-start">
                <svg class="w-5 h-5 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-600 dark:text-neutral-400">Multi-user access</span>
              </li>
              <li class="flex items-start">
                <svg class="w-5 h-5 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-600 dark:text-neutral-400">API access</span>
              </li>
              <li class="flex items-start">
                <svg class="w-5 h-5 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-600 dark:text-neutral-400">Custom integrations</span>
              </li>
              <li class="flex items-start">
                <svg class="w-5 h-5 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-600 dark:text-neutral-400">Dedicated support</span>
              </li>
              <li class="flex items-start">
                <svg class="w-5 h-5 text-success-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-neutral-600 dark:text-neutral-400">White-label options</span>
              </li>
            </ul>
            
            <router-link to="/register">
              <Button variant="primary" size="lg" full-width>Start Free Trial</Button>
            </router-link>
          </Card>
          </div>
          -->

        </div>
      </div>
    </section>
    
    <!-- FAQ Section -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-white dark:bg-dark-800">
      <div class="max-w-4xl mx-auto">
        <div class="text-center mb-16" data-animate>
          <h2 class="text-3xl lg:text-4xl font-bold text-neutral-900 dark:text-neutral-50 mb-4">
            Frequently Asked Questions
          </h2>
          <p class="text-lg text-neutral-600 dark:text-neutral-400">
            Everything you need to know about InvoiceRemindr
          </p>
        </div>
        
        <div class="space-y-6">
          <!-- FAQ Item 1 -->
          <Card hoverable class="transition-all duration-300" data-animate>
            <details class="group">
              <summary class="flex items-center justify-between cursor-pointer list-none">
                <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-50">
                  How does email deliverability work?
                </h3>
                <svg class="w-5 h-5 text-neutral-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
              </summary>
              <p class="mt-4 text-neutral-600 dark:text-neutral-400 leading-relaxed">
                InvoiceRemindr uses your own SMTP settings, giving you full control over email delivery. We support all major email providers (Gmail, Outlook, Mailgun, SendGrid) and provide guidance on setting up SPF, DKIM, and DMARC records to ensure your emails reach clients' inboxes, not spam folders.
              </p>
            </details>
          </Card>

          <!-- FAQ Item 2 -->
          <Card hoverable class="transition-all duration-300" data-animate>
            <details class="group">
              <summary class="flex items-center justify-between cursor-pointer list-none">
                <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-50">
                  Is my data secure?
                </h3>
                <svg class="w-5 h-5 text-neutral-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
              </summary>
              <p class="mt-4 text-neutral-600 dark:text-neutral-400 leading-relaxed">
                Yes. All data is encrypted in transit and at rest. We follow industry-standard security practices and never share your data with third parties. Your invoice information and client details are stored securely and are only accessible by you.
              </p>
            </details>
          </Card>

          <!-- FAQ Item 3 -->
          <Card hoverable class="transition-all duration-300" data-animate>
            <details class="group">
              <summary class="flex items-center justify-between cursor-pointer list-none">
                <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-50">
                  Can I cancel anytime?
                </h3>
                <svg class="w-5 h-5 text-neutral-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
              </summary>
              <p class="mt-4 text-neutral-600 dark:text-neutral-400 leading-relaxed">
                Absolutely. There are no long-term contracts or cancellation fees. You can cancel your subscription at any time from your account settings, and you'll retain access until the end of your billing period.
              </p>
            </details>
          </Card>

          <!-- FAQ Item 4 -->
          <Card hoverable class="transition-all duration-300" data-animate>
            <details class="group">
              <summary class="flex items-center justify-between cursor-pointer list-none">
                <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-50">
                  Do you support my currency?
                </h3>
                <svg class="w-5 h-5 text-neutral-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
              </summary>
              <p class="mt-4 text-neutral-600 dark:text-neutral-400 leading-relaxed">
                InvoiceRemindr supports all major currencies including USD, EUR, GBP, CHF, CAD, JPY, and more. You can set a default currency in your preferences and override it per invoice as needed.
              </p>
            </details>
          </Card>

          <!-- FAQ Item 5 -->
          <Card hoverable class="transition-all duration-300" data-animate>
            <details class="group">
              <summary class="flex items-center justify-between cursor-pointer list-none">
                <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-50">
                  How do reminders get scheduled?
                </h3>
                <svg class="w-5 h-5 text-neutral-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
              </summary>
              <p class="mt-4 text-neutral-600 dark:text-neutral-400 leading-relaxed">
                You create reminder schedules with custom timing (e.g., 7 days before due, on due date, 3 days after). When you add an invoice and assign it a schedule, reminders are automatically queued based on the invoice due date. You can enable/disable reminders per invoice and send manual reminders anytime.
              </p>
            </details>
          </Card>

          <!-- FAQ Item 6 -->
          <Card hoverable class="transition-all duration-300" data-animate>
            <details class="group">
              <summary class="flex items-center justify-between cursor-pointer list-none">
                <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-50">
                  What happens during the free trial?
                </h3>
                <svg class="w-5 h-5 text-neutral-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
              </summary>
              <p class="mt-4 text-neutral-600 dark:text-neutral-400 leading-relaxed">
                You get full access to all features during your 30-day free trial. No credit card required to start. Import your invoices, set up schedules, and send reminders. If you decide to continue after the trial, simply choose a plan and add payment information.
              </p>
            </details>
          </Card>
        </div>
      </div>
    </section>

    <!-- Final CTA Section -->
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
    
    <!-- Footer -->
    <footer class="py-12 px-4 sm:px-6 lg:px-8 bg-neutral-900 dark:bg-dark-950 text-neutral-400">
      <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
          <!-- Brand -->
          <div class="col-span-1 md:col-span-2">
            <router-link to="/" class="flex items-center space-x-3 mb-4 hover:opacity-90 transition-opacity cursor-pointer w-fit">
              <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-secondary-600 rounded-xl flex items-center justify-center shadow-glow-sm">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
              </div>
              <span class="text-xl font-bold text-white">InvoiceRemindr</span>
            </router-link>
            <p class="text-neutral-400 max-w-md">
              Automate your invoice reminders and get paid faster. Focus on growing your business, not chasing payments.
            </p>
          </div>
          
          <!-- Quick Links -->
          <div>
            <h4 class="text-white font-semibold mb-4">Product</h4>
            <ul class="space-y-2">
              <li><a href="#features" class="hover:text-primary-400 transition-colors">Features</a></li>
              <li><a href="#pricing" class="hover:text-primary-400 transition-colors">Pricing</a></li>
            </ul>
          </div>
          
          <!-- Account -->
          <div>
            <h4 class="text-white font-semibold mb-4">Account</h4>
            <ul class="space-y-2">
              <li><router-link to="/login" class="hover:text-primary-400 transition-colors">Sign In</router-link></li>
              <li><router-link to="/register" class="hover:text-primary-400 transition-colors">Sign Up</router-link></li>
            </ul>
          </div>
        </div>
        
        <!-- Bottom Bar -->
        <div class="pt-8 border-t border-neutral-800 flex flex-col md:flex-row justify-between items-center">
          <p class="text-sm text-neutral-500">
            © 2025 InvoiceRemindr. All rights reserved.
          </p>
          <div class="flex space-x-6 mt-4 md:mt-0">
            <router-link to="/privacy-policy" class="text-sm hover:text-primary-400 transition-colors">Privacy Policy</router-link>
            <router-link to="/terms-of-service" class="text-sm hover:text-primary-400 transition-colors">Terms of Service</router-link>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue'
import Button from '@/components/ui/Button.vue'
import Card from '@/components/ui/Card.vue'
import ThemeToggle from '@/components/ThemeToggle.vue'

const mobileMenuOpen = ref(false)
const isScrolled = ref(false)

// Animated counters - using realistic, truthful metrics
const stats = ref({
  invoices: { current: 0, target: 1200, suffix: '+' },
  payments: { current: 0, target: 92, suffix: '%' },
  users: { current: 0, target: 150, suffix: '+' },
  faster: { current: 0, target: 35, suffix: '%' }
})

// Scroll-based animations
const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -100px 0px'
}

// Handle scroll for navbar
const handleScroll = () => {
  isScrolled.value = window.scrollY > 20
}

onMounted(() => {
  // Add scroll listener for navbar effect
  window.addEventListener('scroll', handleScroll)
  
  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', (e) => {
      e.preventDefault()
      const target = document.querySelector(anchor.getAttribute('href'))
      if (target) {
        target.scrollIntoView({ behavior: 'smooth', block: 'start' })
      }
    })
  })

  // Intersection Observer for scroll animations
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('animate-in')
      }
    })
  }, observerOptions)

  // Observe elements with data-animate attribute
  document.querySelectorAll('[data-animate]').forEach(el => {
    observer.observe(el)
  })

  // Animated counter for stats
  const animateCounter = (stat, duration = 2000) => {
    const start = 0
    const end = stat.target
    const increment = end / (duration / 16)
    let current = start

    const timer = setInterval(() => {
      current += increment
      if (current >= end) {
        stat.current = end
        clearInterval(timer)
      } else {
        stat.current = Math.floor(current)
      }
    }, 16)
  }

  // Start counter animation when stats section is visible
  const statsObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        Object.values(stats.value).forEach(stat => animateCounter(stat))
        statsObserver.disconnect()
      }
    })
  }, { threshold: 0.5 })

  const statsSection = document.querySelector('[data-stats]')
  if (statsSection) {
    statsObserver.observe(statsSection)
  }
})

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll)
})
</script>

<style scoped>
.animation-delay-100 {
  animation-delay: 100ms;
}

.animation-delay-200 {
  animation-delay: 200ms;
}

.animation-delay-300 {
  animation-delay: 300ms;
}

.animation-delay-400 {
  animation-delay: 400ms;
}

.animation-delay-500 {
  animation-delay: 500ms;
}

.animation-delay-2000 {
  animation-delay: 2s;
}

.slide-down-enter-active,
.slide-down-leave-active {
  transition: all 0.3s ease-out;
}

.slide-down-enter-from {
  transform: translateY(-10px);
  opacity: 0;
}

.slide-down-leave-to {
  transform: translateY(-10px);
  opacity: 0;
}

/* Scroll-triggered animations */
[data-animate] {
  opacity: 0;
  transform: translateY(30px);
  transition: opacity 0.6s ease-out, transform 0.6s ease-out;
}

[data-animate].animate-in {
  opacity: 1;
  transform: translateY(0);
}

/* Floating animation for hero elements */
@keyframes float {
  0%, 100% {
    transform: translateY(0px);
  }
  50% {
    transform: translateY(-20px);
  }
}

.animate-float {
  animation: float 6s ease-in-out infinite;
}

/* Flame glow animation for Most Popular badge */
@keyframes flame-glow {
  0%, 100% {
    box-shadow: 
      0 0 20px rgba(255, 107, 107, 0.6),
      0 0 40px rgba(255, 107, 107, 0.4),
      0 0 60px rgba(255, 165, 0, 0.3);
  }
  33% {
    box-shadow: 
      0 0 30px rgba(255, 165, 0, 0.7),
      0 0 50px rgba(255, 107, 107, 0.5),
      0 0 70px rgba(255, 165, 0, 0.3);
  }
  66% {
    box-shadow: 
      0 0 25px rgba(255, 107, 107, 0.7),
      0 0 45px rgba(255, 165, 0, 0.5),
      0 0 65px rgba(255, 107, 107, 0.3);
  }
}

.badge-glow {
  animation: flame-glow 3s ease-in-out infinite;
}

/* Popular plan container */
.popular-plan-container {
  transform: scale(1.08);
  transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.popular-plan-container:hover {
  transform: scale(1.12);
}

/* Standard plans - slightly smaller to emphasize Pro */
.standard-plan-container {
  transform: scale(0.95);
  transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.standard-plan-container:hover {
  transform: scale(1.0);
}

/* Glow pulse for CTAs */
@keyframes glow-pulse {
  0%, 100% {
    box-shadow: 0 0 20px rgba(255, 107, 107, 0.4);
  }
  50% {
    box-shadow: 0 0 40px rgba(255, 107, 107, 0.6);
  }
}

/* Icon bounce on hover */
@keyframes icon-bounce {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-8px);
  }
}

/* Gradient shift animation */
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

.animate-gradient {
  background-size: 200% 200%;
  animation: gradient-shift 8s ease infinite;
}

/* Feature card hover effect */
:deep(.card-hover) {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

:deep(.card-hover:hover) {
  transform: translateY(-8px) scale(1.02);
}

:deep(.card-hover:hover .feature-icon) {
  animation: icon-bounce 0.6s ease;
}

/* Pricing card special effect */
:deep(.pricing-card) {
  position: relative;
  overflow: hidden;
  transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.4s ease;
}

/* Regular plans hover */
:deep(.pricing-card:hover) {
  transform: translateY(-12px) scale(1);
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

:deep(.pricing-card::before) {
  content: '';
  position: absolute;
  top: -2px;
  left: -2px;
  right: -2px;
  bottom: -2px;
  background: linear-gradient(45deg, #FF6B6B, #FFA500, #FF6B6B);
  background-size: 400%;
  z-index: -1;
  border-radius: 0.75rem;
  opacity: 0;
  transition: opacity 0.3s ease;
  animation: gradient-shift 3s ease infinite;
}

:deep(.pricing-card:hover::before) {
  opacity: 0.2;
}

/* Override hover for popular plan - let container handle scaling */
:deep(.popular-plan-container .pricing-card:hover) {
  transform: translateY(-12px);
}

:deep(.popular-plan-container:hover .pricing-card::before) {
  opacity: 0.15;
}

/* Override hover for standard plans - let container handle scaling */
:deep(.standard-plan-container .pricing-card:hover) {
  transform: translateY(-12px);
}

:deep(.standard-plan-container:hover .pricing-card::before) {
  opacity: 0.15;
}

/* Smooth scrolling */
html {
  scroll-behavior: smooth;
}

/* Parallax effect for background blobs */
@keyframes blob-float-1 {
  0%, 100% {
    transform: translate(0, 0) scale(1);
  }
  33% {
    transform: translate(30px, -50px) scale(1.1);
  }
  66% {
    transform: translate(-20px, 30px) scale(0.9);
  }
}

@keyframes blob-float-2 {
  0%, 100% {
    transform: translate(0, 0) scale(1);
  }
  33% {
    transform: translate(-40px, 40px) scale(0.9);
  }
  66% {
    transform: translate(30px, -30px) scale(1.1);
  }
}

.blob-1 {
  animation: blob-float-1 20s ease-in-out infinite;
}

.blob-2 {
  animation: blob-float-2 25s ease-in-out infinite;
}
</style>

