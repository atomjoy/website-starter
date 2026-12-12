import { company } from "@/lang/company/en";
import { menu } from "@/lang/menu/en";
import { footer } from "@/lang/footer/en";
import { leads } from "@/lang/leads/en";
import { blog } from "@/lang/blog/en";
import { home } from "@/lang/website/home/en";
import { widget } from "@/lang/widgets/en";
// Składnia: lead_form.input.email lub footer.terms-of-service
export const en = {
    en: "EN",
    pl: "PL",
    ...company,
    ...menu,
    ...footer,
    ...leads,
    ...blog,
    ...home,
    ...widget,
};
