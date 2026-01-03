import { defineStore } from 'pinia'
import clientService from '@/services/clientService'
import { useCrudStore } from '@/composables/useCrudStore'

export const useClientStore = defineStore('clients', {
  ...useCrudStore(clientService, {
    itemsKey: 'clients',
    currentItemKey: 'currentClient',
    fetchMethodName: 'fetchClients',
    getMethodName: 'getClient',
    createMethodName: 'createClient',
    updateMethodName: 'updateClient',
    deleteMethodName: 'deleteClient',
    prependOnCreate: true,
  }),

  // Additional store-specific getters can be added here
  // getters: {
  //   // custom getters
  // },

  // Additional store-specific actions can be added here
  // actions: {
  //   // custom actions
  // }
})
