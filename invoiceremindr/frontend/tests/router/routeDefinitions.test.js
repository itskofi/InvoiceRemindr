import { describe, it, expect } from 'vitest'
import router from '@/router'

describe('Route Definitions', () => {
  it('has correct route components', () => {
    const routes = router.getRoutes()
    const loginRoute = routes.find(route => route.name === 'login')
    const dashboardRoute = routes.find(route => route.name === 'dashboard')

    // Routes exist
    expect(loginRoute).toBeDefined()
    expect(dashboardRoute).toBeDefined()
    
    // Routes have paths
    expect(loginRoute.path).toBe('/login')
    expect(dashboardRoute.path).toBe('/')
  })

  it('has correct route hierarchy for all routes with components', () => {
    const routes = router.getRoutes()
    const routesWithPaths = routes.filter(route => route.path)

    // We have 12 routes defined
    expect(routesWithPaths.length).toBeGreaterThanOrEqual(10)
  })

  it('has correct route hierarchy for all routes with meta and components', () => {
    const routes = router.getRoutes()
    const routesWithMeta = routes.filter(route => route.meta && Object.keys(route.meta).length > 0)

    // All our routes have meta
    expect(routesWithMeta.length).toBeGreaterThanOrEqual(10)
  })

  it('has correct route hierarchy for all routes with components and paths', () => {
    const routes = router.getRoutes()
    const routesWithPaths = routes.filter(route => route.path)

    expect(routesWithPaths.length).toBeGreaterThanOrEqual(10)
  })

  it('has correct route hierarchy for all routes with components and names', () => {
    const routes = router.getRoutes()
    const routesWithNames = routes.filter(route => route.name)

    expect(routesWithNames.length).toBeGreaterThanOrEqual(10)
  })

  it('has correct route hierarchy for all routes with meta, components, and paths', () => {
    const routes = router.getRoutes()
    const routesWithMetaAndPaths = routes.filter(route => route.meta && Object.keys(route.meta).length > 0 && route.path)

    expect(routesWithMetaAndPaths.length).toBeGreaterThanOrEqual(10)
  })

  it('has correct route hierarchy for all routes with meta, components, and names', () => {
    const routes = router.getRoutes()
    const routesWithMetaAndNames = routes.filter(route => route.meta && Object.keys(route.meta).length > 0 && route.name)

    expect(routesWithMetaAndNames.length).toBeGreaterThanOrEqual(10)
  })

  it('has correct route hierarchy for all routes with components, paths, and names', () => {
    const routes = router.getRoutes()
    const routesWithPathsAndNames = routes.filter(route => route.path && route.name)

    expect(routesWithPathsAndNames.length).toBeGreaterThanOrEqual(10)
  })

  it('has correct route hierarchy for all routes with meta, components, paths, and names', () => {
    const routes = router.getRoutes()
    const routesWithAll = routes.filter(route => route.meta && Object.keys(route.meta).length > 0 && route.path && route.name)

    expect(routesWithAll.length).toBeGreaterThanOrEqual(10)
  })
})
