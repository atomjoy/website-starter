import { edit, destroy } from "@/routes/admin/seo";
import type { CardAction, CardColumnRender } from "@/types/admin/cardList";

export const itemColumns: CardColumnRender<any>[] = [
    { key: "url", label: "Url", isHeader: true },
    { key: "title", label: "Meta Title" },
    { key: "canonical", label: "Canonical" },
    {
        key: "created_at",
        label: "Created",
        format: (val: string) => new Date(val).toLocaleDateString("pl-PL"),
    },
];

export const itemActions: CardAction<any>[] = [
    {
        label: "Edit",
        href: (item) => edit.url(item.id),
        method: "get",
        class: "text-gray-700 bg-gray-100 hover:bg-gray-200",
    },
    {
        label: "Delete",
        href: (item) => destroy.url(item.id),
        method: "delete",
        class: "text-red-700 bg-red-50 hover:bg-red-100",
        confirm: "Are you sure you want to remove this item?",
    },
];
