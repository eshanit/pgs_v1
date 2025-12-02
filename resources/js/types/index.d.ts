// resources/js/types/index.d.ts
import { InertiaLinkProps } from '@inertiajs/vue3';
import type { LucideIcon } from 'lucide-vue-next';

export interface Auth {
    user: User;
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

export interface NavItem {
    title: string;
    href: NonNullable<InertiaLinkProps['href']>;
    icon?: LucideIcon;
    isActive?: boolean;
}

export type AppPageProps<
    T extends Record<string, unknown> = Record<string, unknown>,
> = T & {
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
    sidebarOpen: boolean;
};

export interface User {
    id: number;
    name: string;
    email: string;
    avatar?: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
}

export type BreadcrumbItemType = BreadcrumbItem;

// resources/js/types/index.d.ts
export interface SocialIcon {
  icon: string;
  href: string;
  label: string;
  title: string;
}

export interface FooterLink {
  text: string;
  href: string;
}

export interface Story {
  id: number;
  name: string;
  age: number;
  location: string;
  role: string;
  quote: string;
  image: string;
  tags: string[];
  color: string;
  icon: string;
}

export interface StoriesProps {
  stories?: Story[];
  backgroundImage?: string;
}

// Welcome page types
export interface ActionWord {
    text: string;
    color: string;
}

export interface SupportCard {
    title: string;
    description: string;
    image: string;
    icon: string;
    stat: string;
    reason: string;
    source: string;
    gradient: [string, string];
}

export interface LocationItem {
    name: string;
    active: boolean;
}

export interface LocationsProps {
    locations?: LocationItem[];
    backgroundImage?: string;
    mapImage?: string;
}

export interface WelcomePageProps {
    images: string[];
    actionWords: ActionWord[];
    supportCards: SupportCard[];
    backgroundImage: string;
    workShopDetails?: WorkshopCountdownProps;
    stories?: StoriesProps;
    locations?: LocationsProps;
    youthFuture?: YouthFutureProps;
}

// Component-specific types
export interface CarouselProps {
    images: string[];
    actionWords: ActionWord[];
}

export interface SupportProps {
    cards: SupportCard[];
    backgroundImage: string;
}

export interface WorkshopCountdownProps {
    title: string;
    date: string;
    mc_image: string;
    mc_name: string;
    mc_title: string;
    mc_company: string;
}

export interface YouthFutureProps {
  backgroundImage?: string;
  impactApproachImage?: string;
  stats?: Array<{
    value: string;
    label: string;
    color: string;
  }>;
}

export interface StatItem {
  value: string;
  label: string;
  color: string;
}
// HeroIcons type mapping
export type IconName = 'heart' | 'briefcase' | 'shield-check' | 'scale' | 'arrow-right';