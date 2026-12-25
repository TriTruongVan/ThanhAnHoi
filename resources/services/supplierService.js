import axios from '../js/composables/axios'

export const getSupplier = async (page = 1, size = 20, sortBy ='created_at', sortDir = 'desc') => {
    return axios.get(route('supplier.getAll',{page, size, sortBy, sortDir}))
}

export const searchSupplier = async (search = '') => {
    return axios.get(route('supplier.search'), {
        params: {search}
    })
}

export const createSupplier = async (supplier) => {
    return axios.post(route('supplier.create'), supplier)
}

export const getSupplierById = async (id) => {
    return axios.get(route('supplier.getById', id))
}

export const update = async (id, supplier) => {
    return axios.put(route('supplier.update', id), supplier)
}

