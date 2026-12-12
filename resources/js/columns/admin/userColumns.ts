import { h } from "vue";
import { edit, destroy } from "@/routes/admin/users";
import { edit as edit_roles } from "@/routes/admin/users/roles";
import type { CardAction, CardColumnRender } from "@/types/admin/cardList";
import { AuthUser, useAuth } from "@/composables/admin/useAuth";

const { hasRole } = useAuth();

export const userColumns: CardColumnRender<AuthUser>[] = [
    { key: "name", label: "User", isHeader: true },
    { key: "email", label: "E-mail" },
    {
        key: "roles",
        label: "Role",
        render: (roles: string[]) =>
            h(
                "div",
                { class: "flex flex-wrap gap-1" },
                (roles ?? []).map((role) =>
                    h(
                        "span",
                        {
                            class: [
                                "px-2 py-0.5 text-xs font-semibold rounded-full",
                                role === "admin"
                                    ? "bg-purple-100 text-purple-800"
                                    : role === "moderator"
                                      ? "bg-blue-100 text-blue-800"
                                      : "bg-gray-100 text-gray-700",
                            ],
                        },
                        role,
                    ),
                ),
            ),
    },
    {
        key: "created_at",
        label: "Created",
        format: (val: string) => new Date(val).toLocaleDateString("pl-PL"),
    },
];

export const userActions: CardAction<AuthUser>[] = [
    {
        label: "Roles",
        href: (user) => edit_roles.url(user.id),
        method: "get",
        class: "text-gray-700 bg-gray-100 hover:bg-gray-200",
    },
    {
        label: "Edit",
        href: (user) => edit.url(user.id),
        method: "get",
        class: "text-gray-700 bg-gray-100 hover:bg-gray-200",
    },
    {
        label: "Delete",
        href: (user) => destroy.url(user.id),
        method: "delete",
        class: "text-red-700 bg-red-50 hover:bg-red-100",
        show: (user) => !hasRole("admin", user),
        confirm: "Are you sure you want to remove this user?",
    },
];
