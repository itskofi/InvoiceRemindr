export function useAnalytics() {
  const trackEvent = (eventName, properties = {}) => {
    // Plausible Analytics
    if (window.plausible) {
      window.plausible(eventName, { props: properties });
    }

    // Matomo Analytics
    if (window._paq) {
      window._paq.push(["trackEvent", eventName, JSON.stringify(properties)]);
    }

    // Console log für Development
    if (import.meta.env.DEV) {
      console.log("📊 Analytics Event:", eventName, properties);
    }
  };

  const trackPageView = (pageName) => {
    if (window.plausible) {
      window.plausible("pageview");
    }

    if (window._paq) {
      window._paq.push(["setCustomUrl", window.location.href]);
      window._paq.push(["setDocumentTitle", pageName]);
      window._paq.push(["trackPageView"]);
    }

    if (import.meta.env.DEV) {
      console.log("📊 Page View:", pageName);
    }
  };

  return {
    trackEvent,
    trackPageView,
  };
}
