export type EventType = 'page_view' | 'cta_click' | 'form_submit'

export interface Stats {
    date: string
    counts: Record<EventType, number>
    total: number
}