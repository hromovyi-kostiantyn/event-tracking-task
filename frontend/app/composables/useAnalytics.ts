import type { EventType, Stats } from '~/types/analytics'

export const useAnalytics = () => {
    const config = useRuntimeConfig()

    const sessionId = useCookie('session_id', {
        default: () => crypto.randomUUID(),
        maxAge: 60 * 60 * 24,
    })

    const api = $fetch.create({
        baseURL: config.public.apiBase,
        headers: {
            Authorization: `Bearer ${config.public.analyticsToken}`,
        },
    })

    const sendEvent = async (type: EventType): Promise<boolean> => {
        try {
            const idempotencyKey = crypto.randomUUID()

            await api('/v1/events', {
                method: 'POST',
                headers: { 'X-Idempotency-Key': idempotencyKey },
                body: {
                    type,
                    ts: new Date().toISOString(),
                    session_id: sessionId.value,
                },
            })
            return true
        } catch (e) {
            console.error('failed to send event:', e)
            return false
        }
    }

    const getStats = async (): Promise<Stats | null> => {
        try {
            return await api<Stats>('/v1/stats/today')
        } catch (e) {
            console.error('failed to fetch stats', e)
            return null
        }
    }

    return { sendEvent, getStats, sessionId }
}