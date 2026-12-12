import { edit, destroy } from "@/routes/admin/users";
import type { CardColumn, CardAction } from "@/types/admin/cardList";
import { AuthUser, useAuth } from '@/composables/admin/useAuth';

const { hasRole } = useAuth();

export const userColumns: CardColumn<AuthUser>[] = [
    { key: "name", label: "Użytkownik", isHeader: true },
    { key: "email", label: "E-mail" },
    {
        key: "role",
        label: "Rola",
        badge: (val: string) =>
            val === "admin"
                ? "bg-purple-100 text-purple-800"
                : "bg-gray-100 text-gray-700",
    },
    {
        key: "created_at",
        label: "Dołączył",
        format: (val: string) => new Date(val).toLocaleDateString("pl-PL"),
    },
];

export const userActions: CardAction<AuthUser>[] = [
    {
        label: "Edytuj",
        href: (user) => edit.url(user.id),
        method: "get",
        class: "text-gray-700 bg-gray-100 hover:bg-gray-200",
    },
    {
        label: "Usuń",
        href: (user) => destroy.url(user.id),
        method: "delete",
        class: "text-red-700 bg-red-50 hover:bg-red-100",
        show: (user) => !hasRole("admin", user),
        confirm: "Na pewno usunąć tego użytkownika?",
    },
];

