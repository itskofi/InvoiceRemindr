import { createRouter, createWebHistory } from "vue-router";
import { useAuthStore } from "@/stores/auth";

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: "/",
      name: "landing",
      component: () =>
        import.meta.env.VITE_COMING_SOON_MODE === "true"
          ? import("../views/ComingSoonView.vue")
          : import("../views/LandingView.vue"),
      meta: { requiresGuest: true },
    },
    {
      path: "/login",
      name: "login",
      component: () => import("../views/LoginView.vue"),
      meta: { requiresGuest: true },
    },
    {
      path: "/register",
      name: "register",
      component: () => import("../views/RegisterView.vue"),
      meta: { requiresGuest: true },
    },
    {
      path: "/verify-email",
      name: "verify-email",
      component: () => import("../views/EmailVerificationView.vue"),
    },
    {
      path: "/forgot-password",
      name: "forgot-password",
      component: () => import("../views/ForgotPasswordView.vue"),
      meta: { requiresGuest: true },
    },
    {
      path: "/reset-password",
      name: "reset-password",
      component: () => import("../views/ResetPasswordView.vue"),
      meta: { requiresGuest: true },
    },
    {
      path: "/dashboard",
      name: "dashboard",
      component: () => import("../views/DashboardView.vue"),
      meta: { requiresAuth: true },
    },
    {
      path: "/invoices",
      name: "invoices",
      component: () => import("../views/InvoicesListView.vue"),
      meta: { requiresAuth: true },
    },
    {
      path: "/invoices/new",
      name: "invoice-new",
      component: () => import("../views/InvoiceFormView.vue"),
      meta: { requiresAuth: true },
    },
    {
      path: "/invoices/:id/edit",
      name: "invoice-edit",
      component: () => import("../views/InvoiceFormView.vue"),
      meta: { requiresAuth: true },
    },
    {
      path: "/invoices/:id",
      name: "invoice-detail",
      component: () => import("../views/InvoiceDetailView.vue"),
      meta: { requiresAuth: true },
    },
    {
      path: "/clients",
      name: "clients",
      component: () => import("../views/ClientsListView.vue"),
      meta: { requiresAuth: true },
    },
    {
      path: "/clients/new",
      name: "client-new",
      component: () => import("../views/ClientFormView.vue"),
      meta: { requiresAuth: true },
    },
    {
      path: "/clients/:id/edit",
      name: "client-edit",
      component: () => import("../views/ClientFormView.vue"),
      meta: { requiresAuth: true },
    },
    {
      path: "/reminder-schedules",
      name: "reminder-schedules",
      component: () => import("../views/ReminderSchedulesView.vue"),
      meta: { requiresAuth: true },
    },
    {
      path: "/email-templates",
      name: "email-templates",
      component: () => import("../views/EmailTemplatesView.vue"),
      meta: { requiresAuth: true },
    },
    {
      path: "/settings",
      name: "settings",
      component: () => import("../views/SettingsView.vue"),
      meta: { requiresAuth: true },
    },
    {
      path: "/subscription",
      name: "subscription",
      component: () => import("../views/SubscriptionView.vue"),
      meta: { requiresAuth: true },
    },
    {
      path: "/subscription/thank-you",
      name: "subscription-thank-you",
      component: () => import("../views/SubscriptionThankYouView.vue"),
      meta: { requiresAuth: true },
    },
    {
      path: "/checkout",
      name: "checkout",
      component: () => import("../views/CheckoutView.vue"),
      meta: { requiresAuth: true },
    },
    {
      path: "/privacy-policy",
      name: "privacy-policy",
      component: () => import("../views/PrivacyPolicyView.vue"),
    },
    {
      path: "/terms-of-service",
      name: "terms-of-service",
      component: () => import("../views/TermsOfServiceView.vue"),
    },
    {
      path: "/imprint",
      name: "imprint",
      component: () => import("../views/ImprintView.vue"),
    },
  ],
});

// Navigation guards

// Coming Soon Mode Guard
router.beforeEach((to, from, next) => {
  const isComingSoonMode = import.meta.env.VITE_COMING_SOON_MODE === "true";
  const allowedRoutes = ["landing", "privacy-policy", "terms-of-service", "imprint"];

  if (isComingSoonMode && !allowedRoutes.includes(to.name)) {
    // Logout: Clear localStorage
    localStorage.removeItem("authToken");
    localStorage.removeItem("user");
    next({ name: "landing" });
  } else {
    next();
  }
});

// Auth Guard
router.beforeEach((to, from, next) => {
  const authStore = useAuthStore();

  // Initialize auth state from localStorage
  authStore.initializeAuth();

  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next("/login");
  } else if (to.meta.requiresGuest && authStore.isAuthenticated) {
    next("/dashboard");
  } else {
    next();
  }
});

export default router;
