(() => {
  const header = document.querySelector("[data-site-header]");
  const menuToggle = document.querySelector("[data-menu-toggle]");
  const menuPanel = document.querySelector("[data-menu-panel]");
  const mapCanvas = document.querySelector("[data-location-map-canvas]");
  const mapTitle = document.querySelector("[data-location-map-title]");
  const mapSubtitle = document.querySelector("[data-location-map-subtitle]");
  const mapBadge = document.querySelector("[data-location-map-badge]");
  const mapAddress = document.querySelector("[data-location-map-address]");
  const mapPhone = document.querySelector("[data-location-map-phone]");
  const mapPhoneLink = document.querySelector("[data-location-map-phone-link]");
  const mapPhoneAction = document.querySelector("[data-location-map-phone-action]");
  const mapEmail = document.querySelector("[data-location-map-email]");
  const mapEmailLink = document.querySelector("[data-location-map-email-link]");
  const mapHours = document.querySelector("[data-location-map-hours]");
  const mapRoute = document.querySelector("[data-location-route]");
  const locationSearch = document.querySelector("[data-location-search]");
  const locationSearchStatus = document.querySelector("[data-location-search-status]");
  const locationEmpty = document.querySelector("[data-location-empty]");
  const locationCards = document.querySelectorAll("[data-location-card]");
  const locationButtons = document.querySelectorAll("[data-location-trigger]");
  const galleryCarousel = document.querySelector("[data-gallery-carousel]");
  const galleryCarouselTrack = document.querySelector("[data-gallery-carousel-track]");
  const galleryCarouselPrev = document.querySelector("[data-gallery-carousel-prev]");
  const galleryCarouselNext = document.querySelector("[data-gallery-carousel-next]");
  const galleryLightboxItems = document.querySelectorAll("[data-gallery-lightbox-item]");
  const galleryLightboxModal = document.querySelector("[data-gallery-lightbox-modal]");
  const galleryLightboxDialog = document.querySelector(".gallery-lightbox__dialog");
  const galleryLightboxImage = document.querySelector("[data-gallery-lightbox-image]");
  const galleryLightboxPrev = document.querySelector("[data-gallery-lightbox-prev]");
  const galleryLightboxNext = document.querySelector("[data-gallery-lightbox-next]");
  const galleryLightboxCloseButtons = document.querySelectorAll("[data-gallery-lightbox-close]");
  const catalogWhatsappButtons = document.querySelectorAll("[data-catalog-whatsapp-trigger]");
  const revealItems = document.querySelectorAll("[data-reveal]");
  const revealGroups = document.querySelectorAll("[data-reveal-group]");

  const normalizeText = (value) =>
    (value || "")
      .toString()
      .normalize("NFD")
      .replace(/[\u0300-\u036f]/g, "")
      .toLowerCase()
      .trim();

  if (header) {
    const onScroll = () => {
      header.classList.toggle("is-scrolled", window.scrollY > 12);
    };

    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
  }

  if (menuToggle && menuPanel) {
    menuToggle.addEventListener("click", () => {
      const expanded = menuToggle.getAttribute("aria-expanded") === "true";
      menuToggle.setAttribute("aria-expanded", String(!expanded));
      menuPanel.classList.toggle("is-open");
      document.body.classList.toggle("menu-open");
    });
  }

  if ((mapCanvas || mapTitle) && locationButtons.length) {
    const locations = Array.from(locationButtons)
      .map((button) => {
        const lat = Number.parseFloat(button.getAttribute("data-lat") || "");
        const lng = Number.parseFloat(button.getAttribute("data-lng") || "");

        return {
          button,
          card: button.closest("[data-location-card]"),
          title: button.getAttribute("data-title") || "Rotec",
          subtitle: button.getAttribute("data-subtitle") || "",
          badge: button.getAttribute("data-badge") || "Locacion destacada",
          address: button.getAttribute("data-address") || "",
          phone: button.getAttribute("data-phone") || "",
          phoneHref: button.getAttribute("data-phone-href") || "",
          email: button.getAttribute("data-email") || "",
          hours: button.getAttribute("data-hours") || "",
          route: button.getAttribute("data-route") || "https://www.google.com/maps",
          lat,
          lng,
          marker: null,
          searchValue: normalizeText(
            [
              button.getAttribute("data-title"),
              button.getAttribute("data-subtitle"),
              button.getAttribute("data-badge"),
              button.getAttribute("data-address"),
            ].join(" ")
          ),
        };
      })
      .filter((location) => location.card);

    if (locations.length) {
      let currentLocation = null;
      let map = null;

      const hasInteractiveMap = Boolean(mapCanvas && window.L);

      const getVisibleLocations = () => locations.filter((location) => !location.card.hidden);
      const getVisibleMarkerLocations = () =>
        getVisibleLocations().filter(
          (location) => Number.isFinite(location.lat) && Number.isFinite(location.lng) && location.marker
        );

      const createMarkerIcon = (isActive = false) =>
        window.L.divIcon({
          className: `rotec-marker${isActive ? " rotec-marker--active" : ""}`,
          html: "<span></span>",
          iconSize: [22, 22],
          iconAnchor: [11, 11],
          popupAnchor: [0, -14],
        });

      const syncMarkerVisibility = () => {
        if (!map) {
          return;
        }

        locations.forEach((location) => {
          if (!location.marker) {
            return;
          }

          if (location.card.hidden) {
            if (map.hasLayer(location.marker)) {
              map.removeLayer(location.marker);
            }
            return;
          }

          if (!map.hasLayer(location.marker)) {
            location.marker.addTo(map);
          }
        });
      };

      const updateMarkerState = () => {
        if (!map) {
          return;
        }

        locations.forEach((location) => {
          if (!location.marker) {
            return;
          }

          location.marker.setIcon(createMarkerIcon(location === currentLocation));
        });
      };

      const fitMapToVisibleMarkers = () => {
        if (!map) {
          return;
        }

        const visibleMarkerLocations = getVisibleMarkerLocations();

        if (!visibleMarkerLocations.length) {
          return;
        }

        if (visibleMarkerLocations.length === 1) {
          map.setView([visibleMarkerLocations[0].lat, visibleMarkerLocations[0].lng], 12, {
            animate: true,
          });
          return;
        }

        const bounds = window.L.latLngBounds(
          visibleMarkerLocations.map((location) => [location.lat, location.lng])
        );

        map.fitBounds(bounds, {
          padding: [32, 32],
          maxZoom: 6,
        });
      };

      if (hasInteractiveMap) {
        map = window.L.map(mapCanvas, {
          zoomControl: true,
          scrollWheelZoom: false,
        });

        window.L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
          attribution: '&copy; OpenStreetMap contributors',
        }).addTo(map);

        locations.forEach((location) => {
          if (!Number.isFinite(location.lat) || !Number.isFinite(location.lng)) {
            return;
          }

          location.marker = window.L.marker([location.lat, location.lng], {
            icon: createMarkerIcon(false),
            keyboard: false,
          });

          location.marker.bindPopup(
            `<strong>${location.title}</strong><br><span>${location.subtitle}</span>`,
            {
              closeButton: false,
              autoPan: false,
            }
          );

          location.marker.on("click", () => {
            setLocationState(location, { maintainOverview: true });
          });
        });

        requestAnimationFrame(() => {
          map.invalidateSize();
          syncMarkerVisibility();
          fitMapToVisibleMarkers();
        });

        window.addEventListener(
          "resize",
          () => {
            requestAnimationFrame(() => {
              if (!map) {
                return;
              }

              map.invalidateSize();
              fitMapToVisibleMarkers();
            });
          },
          { passive: true }
        );
      } else if (mapCanvas) {
        mapCanvas.innerHTML =
          '<div class="location-map-fallback">No fue posible cargar el mapa. Usa el boton de Google Maps para abrir la ruta.</div>';
      }

      const updateSearchStatus = (count, query) => {
        if (!locationSearchStatus) {
          return;
        }

        if (!query) {
          locationSearchStatus.textContent =
            count === 1 ? "1 sucursal disponible" : `${count} sucursales disponibles`;
          return;
        }

        locationSearchStatus.textContent =
          count === 1
            ? `1 resultado para "${query}"`
            : `${count} resultados para "${query}"`;
      };

      const setLocationState = (targetLocation, options = {}) => {
        if (!targetLocation || targetLocation.card.hidden) {
          return;
        }

        currentLocation = targetLocation;

        locationCards.forEach((card) => {
          card.classList.toggle("is-active", card === targetLocation.card);
        });

        locationButtons.forEach((button) => {
          button.setAttribute("aria-pressed", String(button === targetLocation.button));
        });

        if (mapTitle) {
          mapTitle.textContent = targetLocation.title;
        }

        if (mapSubtitle) {
          mapSubtitle.textContent = targetLocation.subtitle;
        }

        if (mapBadge) {
          mapBadge.textContent = targetLocation.badge;
        }

        if (mapAddress) {
          mapAddress.textContent = targetLocation.address;
        }

        if (mapPhone) {
          mapPhone.textContent = targetLocation.phone;
        }

        if (mapPhoneLink) {
          mapPhoneLink.setAttribute("href", `tel:${targetLocation.phoneHref}`);
        }

        if (mapPhoneAction) {
          mapPhoneAction.setAttribute("href", `tel:${targetLocation.phoneHref}`);
        }

        if (mapEmail) {
          mapEmail.textContent = targetLocation.email;
        }

        if (mapEmailLink) {
          mapEmailLink.setAttribute("href", `mailto:${targetLocation.email}`);
        }

        if (mapHours) {
          mapHours.textContent = targetLocation.hours;
        }

        if (mapRoute) {
          mapRoute.setAttribute("href", targetLocation.route);
        }

        syncMarkerVisibility();
        updateMarkerState();

        if (targetLocation.marker) {
          targetLocation.marker.openPopup();

          if (!options.maintainOverview && getVisibleMarkerLocations().length <= 1 && map) {
            map.setView([targetLocation.lat, targetLocation.lng], 12, {
              animate: true,
            });
          }
        }
      };

      const activeLocation =
        locations.find((location) => location.card?.classList.contains("is-active")) || locations[0];

      setLocationState(activeLocation);

      locations.forEach((location) => {
        location.button.addEventListener("click", () => {
          setLocationState(location, { maintainOverview: true });

          if (window.innerWidth < 861 && mapCanvas) {
            mapCanvas.scrollIntoView({
              behavior: "smooth",
              block: "center",
            });
          }
        });
      });

      if (locationSearch) {
        const applyLocationFilter = () => {
          const query = normalizeText(locationSearch.value);
          let visibleCount = 0;

          locations.forEach((location) => {
            const isVisible = !query || location.searchValue.includes(query);
            location.card.hidden = !isVisible;

            if (isVisible) {
              visibleCount += 1;
            }
          });

          if (locationEmpty) {
            locationEmpty.hidden = visibleCount > 0;
          }

          updateSearchStatus(visibleCount, locationSearch.value.trim());
          syncMarkerVisibility();

          const visibleLocations = getVisibleLocations();

          if (!visibleLocations.length) {
            locationCards.forEach((card) => card.classList.remove("is-active"));
            locationButtons.forEach((button) => button.setAttribute("aria-pressed", "false"));
            updateMarkerState();
            return;
          }

          if (!currentLocation || currentLocation.card.hidden) {
            setLocationState(visibleLocations[0], { maintainOverview: true });
          }

          fitMapToVisibleMarkers();
        };

        locationSearch.addEventListener("input", applyLocationFilter);
        applyLocationFilter();
      } else {
        updateSearchStatus(locations.length, "");
        syncMarkerVisibility();
        fitMapToVisibleMarkers();
      }
    }
  }

  if (galleryCarousel && galleryCarouselTrack && galleryCarouselPrev && galleryCarouselNext) {
    const updateCarouselNav = () => {
      const maxScroll = galleryCarouselTrack.scrollWidth - galleryCarouselTrack.clientWidth;
      const canScroll = maxScroll > 4;

      galleryCarouselPrev.hidden = !canScroll;
      galleryCarouselNext.hidden = !canScroll;

      if (!canScroll) {
        return;
      }

      galleryCarouselPrev.disabled = galleryCarouselTrack.scrollLeft <= 2;
      galleryCarouselNext.disabled = galleryCarouselTrack.scrollLeft >= maxScroll - 2;
    };

    const scrollCarouselBy = (direction) => {
      const step = Math.max(220, Math.round(galleryCarouselTrack.clientWidth * 0.78));
      galleryCarouselTrack.scrollBy({
        left: direction * step,
        behavior: "smooth",
      });
    };

    galleryCarouselPrev.addEventListener("click", () => scrollCarouselBy(-1));
    galleryCarouselNext.addEventListener("click", () => scrollCarouselBy(1));
    galleryCarouselTrack.addEventListener("scroll", updateCarouselNav, { passive: true });
    window.addEventListener("resize", updateCarouselNav, { passive: true });

    updateCarouselNav();
  }

  if (galleryLightboxItems.length && galleryLightboxModal && galleryLightboxImage) {
    const galleryItems = Array.from(galleryLightboxItems)
      .map((item) => {
        const src = item.getAttribute("data-gallery-src") || "";
        const alt = item.getAttribute("data-gallery-alt") || "";

        if (!src) {
          return null;
        }

        return {
          trigger: item,
          src,
          alt,
        };
      })
      .filter(Boolean);

    if (galleryItems.length) {
      let currentIndex = 0;
      let lastFocusedElement = null;
      const canNavigate = galleryItems.length > 1;
      const reduceMotion =
        window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

      if (!canNavigate) {
        if (galleryLightboxPrev) {
          galleryLightboxPrev.hidden = true;
          galleryLightboxPrev.setAttribute("disabled", "disabled");
        }

        if (galleryLightboxNext) {
          galleryLightboxNext.hidden = true;
          galleryLightboxNext.setAttribute("disabled", "disabled");
        }
      }

      const normalizeIndex = (value) => {
        if (!galleryItems.length) {
          return 0;
        }

        return (value + galleryItems.length) % galleryItems.length;
      };

      const renderLightboxImage = () => {
        const current = galleryItems[currentIndex];

        if (!current) {
          return;
        }

        galleryLightboxImage.setAttribute("src", current.src);
        galleryLightboxImage.setAttribute("alt", current.alt);
      };

      const openLightbox = (index) => {
        currentIndex = normalizeIndex(index);
        lastFocusedElement = document.activeElement instanceof HTMLElement ? document.activeElement : null;
        renderLightboxImage();
        galleryLightboxModal.removeAttribute("hidden");
        galleryLightboxModal.classList.add("is-open");
        document.body.classList.add("lightbox-open");

        if (galleryLightboxDialog) {
          galleryLightboxDialog.focus();
        }
      };

      const closeLightbox = () => {
        galleryLightboxModal.classList.remove("is-open");

        const hideDelayMs = reduceMotion ? 0 : 200;

        window.setTimeout(() => {
          galleryLightboxModal.setAttribute("hidden", "");
          galleryLightboxImage.removeAttribute("src");
          document.body.classList.remove("lightbox-open");

          if (lastFocusedElement) {
            lastFocusedElement.focus();
          }
        }, hideDelayMs);
      };

      const navigateLightbox = (step) => {
        if (!canNavigate) {
          return;
        }

        currentIndex = normalizeIndex(currentIndex + step);
        renderLightboxImage();
      };

      galleryItems.forEach((item, index) => {
        item.trigger.addEventListener("click", (event) => {
          event.preventDefault();
          event.stopPropagation();
          openLightbox(index);
        });
      });

      if (galleryLightboxPrev && canNavigate) {
        galleryLightboxPrev.addEventListener("click", () => navigateLightbox(-1));
      }

      if (galleryLightboxNext && canNavigate) {
        galleryLightboxNext.addEventListener("click", () => navigateLightbox(1));
      }

      galleryLightboxCloseButtons.forEach((button) => {
        button.addEventListener("click", closeLightbox);
      });

      document.addEventListener("keydown", (event) => {
        if (galleryLightboxModal.hidden) {
          return;
        }

        if (event.key === "Escape") {
          closeLightbox();
          return;
        }

        if (event.key === "ArrowLeft") {
          if (canNavigate) {
            navigateLightbox(-1);
          }
        }

        if (event.key === "ArrowRight") {
          if (canNavigate) {
            navigateLightbox(1);
          }
        }
      });
    }
  }

  if (catalogWhatsappButtons.length) {
    catalogWhatsappButtons.forEach((button) => {
      button.addEventListener("click", (event) => {
        const container = button.closest("[data-catalog-whatsapp]");
        const quantityInput = container?.querySelector("[data-catalog-whatsapp-qty]");
        const rawQuantity = quantityInput ? Number.parseInt(quantityInput.value, 10) : 1;
        const quantity = Number.isInteger(rawQuantity) && rawQuantity > 0 ? rawQuantity : 1;
        const number = (button.getAttribute("data-wa-number") || "").replace(/\D+/g, "");
        const product = button.getAttribute("data-wa-product") || "Producto Rotec";
        const productUrl = button.getAttribute("data-wa-url") || window.location.href;
        const sku = button.getAttribute("data-wa-sku") || "";

        if (!number) {
          return;
        }

        if (quantityInput) {
          quantityInput.value = String(quantity);
        }

        const lines = [
          "Hola, me interesa este producto de Rotec.",
          `Producto: ${product}`,
          `Cantidad: ${quantity}`,
        ];

        if (sku) {
          lines.push(`SKU: ${sku}`);
        }

        if (productUrl) {
          lines.push(`Enlace: ${productUrl}`);
        }

        const whatsappUrl = `https://wa.me/${number}?text=${encodeURIComponent(lines.join("\n"))}`;

        button.setAttribute("href", whatsappUrl);
        event.preventDefault();

        const popup = window.open(whatsappUrl, "_blank", "noopener");

        if (!popup) {
          window.location.href = whatsappUrl;
        }
      });
    });
  }

  if (revealGroups.length) {
    revealGroups.forEach((group) => {
      const groupItems = group.querySelectorAll("[data-reveal]");

      groupItems.forEach((item, index) => {
        item.style.setProperty("--reveal-delay", `${index * 120}ms`);
      });
    });
  }

  if ("IntersectionObserver" in window && revealItems.length) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) {
            return;
          }

          entry.target.classList.add("is-visible");
          observer.unobserve(entry.target);
        });
      },
      {
        rootMargin: "0px 0px -10% 0px",
        threshold: 0.16,
      }
    );

    revealItems.forEach((item) => observer.observe(item));
  } else {
    revealItems.forEach((item) => item.classList.add("is-visible"));
  }
})();
