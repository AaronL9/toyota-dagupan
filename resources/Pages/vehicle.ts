import axios from "axios";
import { HSStaticMethods } from "preline";
import Swal from "sweetalert2";

interface HeroVariant {
  id: number;
  model: string;
  image: string;
  showPrice: boolean;
  price: string;
  priceMonth: string;
  colors: { id: number; title: string; hex: string; image: string }[];
}

/**
 * Vehicle (single) showroom page: Alpine component for the vehicle detail view.
 * Provides showAccordionModal() to open the SweetAlert2 Preline accordion template.
 */
export default function VehiclePage() {
  Alpine.data("variantCarousel", () => ({
    atStart: true,
    atEnd: true,

    init() {
      this.$nextTick(() => this.update());
    },

    update() {
      const { scrollLeft, clientWidth, scrollWidth } = this.$refs.track;
      // 1px of tolerance for fractional scroll positions.
      this.atStart = scrollLeft <= 1;
      this.atEnd = scrollLeft + clientWidth >= scrollWidth - 1;
    },

    /** Scroll by one card: -1 for previous, 1 for next. */
    move(step: number) {
      const track = this.$refs.track;
      const card = track.firstElementChild as HTMLElement | null;
      if (!card) return;
      const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
      track.scrollBy({ left: step * (card.offsetWidth + gap) });
    },
  }));

  Alpine.data("vehiclePage", (variants: HeroVariant[], defaultId: number) => ({
    selectedId: defaultId,
    heroImage: variants.find((v) => v.id === defaultId)?.image ?? "",
    heroLoading: true,

    get selected(): HeroVariant {
      return variants.find((v) => v.id === this.selectedId) ?? variants[0];
    },

    /** Name of the color shown in the top section, derived from its image. */
    get colorTitle(): string {
      return this.selected.colors.find((c) => c.image === this.heroImage)?.title ?? "";
    },

    setHeroImage(image: string) {
      // An unchanged src never fires "load", which would leave the spinner on.
      if (image === this.heroImage) return;
      this.heroLoading = true;
      this.heroImage = image;
    },

    /** Show a variant in the top section, in the color picked on its card. */
    selectVariant(id: number, image: string) {
      this.selectedId = id;
      this.setHeroImage(image);
      this.$refs.hero.scrollIntoView({ behavior: "smooth", block: "start" });
    },

    showAccordionModal(data: any) {

      Alpine.store('fullSpec', data);

      // for (const [key, val] of Object.entries(data)) {
      //   console.log(key, val);
      // }

      Swal.fire({
        template: "#swal-vehicles-accordion",
        showConfirmButton: false,
        customClass: {
          popup: "w-full max-w-2xl bg-white rounded-lg shadow-md p-0 overflow-hidden",
          htmlContainer: "p-2!",
          footer: "border-t border-gray-200 pt-4 pb-4 px-6",
        },

        didOpen: () => {
          HSStaticMethods.autoInit('accordion');
        },
      });
    },

    async onSubmitContact(e: Event) {
      const form = e.target;

      if (!(form instanceof HTMLFormElement)) return;

      try {
        const { data } = await axios.post('/api/inquiry', form, {
          headers: {
            'Content-Type': 'application/json'
          }
        })

        const csrf_field = document.getElementById('csrf_field') as HTMLInputElement;
        csrf_field.value = data.csrf_token

        Swal.fire({
          title: 'Success',
          icon: 'success',
          text: 'Your message has been sent',
          showCloseButton: true,
        })

        form.reset();

      } catch (error) {

      }
    }
  }));
}
