import axios from "axios";
import { HSStaticMethods } from "preline";
import Swal from "sweetalert2";

type VehicleColor = { image: string; name: string; hex: string };

type Variant = {
  id: number | null;
  model: string;
  image: string;
  showPrice: boolean;
  price: string;
  monthly: string;
  colors: VehicleColor[];
  colorName?: string;
};

/**
 * Vehicle (single) showroom page: Alpine component for the vehicle detail view.
 */
export default function VehiclePage() {
  Alpine.data("vehiclePage", (initial: Variant) => ({
    selected: initial,
    mainImage: initial.image,
    mainLoading: true,

    setImage(src: string) {
      // Same src never fires "load" again, so only show the spinner on a change
      if (src === this.mainImage) return;
      this.mainLoading = true;
      this.mainImage = src;
    },

    setColor(color: VehicleColor) {
      this.selected.colorName = color.name;
      this.setImage(color.image);
    },

    selectVariant(variant: Variant, image: string) {
      const color = variant.colors.find((c) => c.image === image);
      this.selected = { ...variant, colorName: color?.name ?? "" };
      this.setImage(image);
      this.$refs.showcase.scrollIntoView({ behavior: "smooth", block: "start" });
    },

    showAccordionModal(data: any) {
      Alpine.store('fullSpec', data);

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
          headers: { 'Content-Type': 'application/json' }
        });

        const csrf_field = document.getElementById('csrf_field') as HTMLInputElement;
        csrf_field.value = data.csrf_token;

        Swal.fire({
          title: 'Success',
          icon: 'success',
          text: 'Your message has been sent',
          showCloseButton: true,
        });

        form.reset();
      } catch (error) {
        Swal.fire({ icon: 'error', title: 'Message not sent', text: 'Please try again.' });
      }
    }
  }));
}