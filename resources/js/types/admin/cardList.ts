import type { Method } from "@inertiajs/core";

import type { VNode } from "vue";

export interface CardColumnRender<T> {
    key: keyof T | string;
    label: string;
    isHeader?: boolean;
    format?: (val: any, item: T) => string;
    render?: (val: any, item: T) => VNode | VNode[] | string;
}

export interface CardColumn<T = any> {
    key: string;
    label: string;
    isHeader?: boolean;
    badge?: boolean | ((val: any, item: T) => string);
    format?: (val: any, item: T) => string | number;
}

export interface CardAction<T = any> {
    label: string;
    href: (item: T) => string;
    method?: Method;
    class?: string;
    show?: (item: T) => boolean;
    confirm?: string;
}

export interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

export interface PaginatedData<T> {
    data: T[];
    links: PaginationLink[];
    current_page?: number;
    last_page?: number;
    total?: number;
    meta?: {
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
        links: PaginationLink[];
    };
}