import { company } from "@/lang/company/pl";
import { menu } from "@/lang/menu/pl";
import { footer } from "@/lang/footer/pl";
import { leads } from "@/lang/leads/pl";
import { blog } from "@/lang/blog/pl";
import { widget } from "@/lang/widgets/pl";
// Składnia: lead_form.input.user-email lub footer.link.terms-of-service
export const pl = {
    en: "EN",
    pl: "PL",
    ...company,
    ...menu,
    ...footer,
    ...leads,
    ...blog,
    ...widget,
};
