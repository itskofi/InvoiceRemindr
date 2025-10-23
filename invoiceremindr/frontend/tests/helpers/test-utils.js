import { vi } from 'vitest'

/**
 * Create a mock router for testing
 */
export function createMockRouter() {
  return {
    push: vi.fn(),
    replace: vi.fn(),
    go: vi.fn(),
    back: vi.fn(),
    forward: vi.fn(),
    currentRoute: {
      value: {
        name: '',
        path: '',
        params: {},
        query: {},
        meta: {}
      }
    },
    options: {
      history: {
        base: '/'
      }
    }
  }
}

/**
 * Create a mock store for testing
 */
export function createMockStore(initialState = {}) {
  return {
    state: initialState,
    commit: vi.fn(),
    dispatch: vi.fn(),
    getters: {}
  }
}

/**
 * Wait for next tick
 */
export async function nextTick() {
  return new Promise(resolve => setTimeout(resolve, 0))
}

/**
 * Flush all promises
 */
export async function flushPromises() {
  return new Promise(resolve => setImmediate(resolve))
}
