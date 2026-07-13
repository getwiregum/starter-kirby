export default function wiregum() {
  const configElement = document.querySelector("[data-wiregum-config]");

  if (!configElement) {
    return;
  }

  let config;

  try {
    config = JSON.parse(configElement.textContent);
  } catch {
    return;
  }

  const productReferences = Array.from(document.querySelectorAll("[data-wiregum-product]"))
    .map((element) => element.getAttribute("data-wiregum-product"))
    .filter(Boolean);

  if (!config.widgetUrl || !config.organization || productReferences.length === 0) {
    return;
  }

  const productsUrl = new URL("/api/storefront/products", config.widgetUrl);
  productsUrl.searchParams.set("organization", config.organization);
  productsUrl.searchParams.set("products", productReferences.join(","));
  productsUrl.searchParams.set("locale", config.locale || "en");

  // data-wiregum-status on <html> drives the CSS loading skeleton:
  // "loading" while the widget is fetched, "ready" once it has hydrated,
  // "unavailable" when the storefront cannot be reached from this origin.
  document.documentElement.dataset.wiregumStatus = "loading";

  window.addEventListener(
    "wiregum:cart:updated",
    () => {
      document.documentElement.dataset.wiregumStatus = "ready";
    },
    { once: true }
  );

  // Do not let an unavailable or unauthorized endpoint replace the Kirby product card with an error message.
  fetch(productsUrl)
    .then((response) => {
      if (!response.ok) {
        throw new Error("WireGum storefront is unavailable");
      }

      const script = document.createElement("script");
      script.async = true;
      script.src = config.widgetUrl;
      script.dataset.wiregumOrganization = config.organization;
      script.dataset.wiregumLocale = config.locale || "en";
      script.dataset.wiregumSuccessPath = config.successPath || "/";
      script.dataset.wiregumCancelPath = config.cancelPath || "/shop";
      document.head.append(script);
    })
    .catch(() => {
      document.documentElement.dataset.wiregumStatus = "unavailable";
      document.querySelectorAll("[data-wiregum-add-to-cart]").forEach((button) => {
        button.disabled = true;
        button.setAttribute("aria-disabled", "true");
        button.title = "Authorize this storefront origin in WireGum to enable checkout.";
      });
    });
}
