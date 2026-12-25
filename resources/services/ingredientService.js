import axios from '../js/composables/axios'

export const getIngredient = async (page = 1, size = 20, sortBy ='created_at', sortDir = 'desc', search='') => {
    return axios.get(route('ingredient.getAll', {page, size, sortBy, sortDir, search}))
}

export const searchIngredient = async (search = '') => {
    return axios.get(route('ingredient.search'), {
        params: {search}
    })
}

export const create = async (name, unit) => {
    return axios.post(route('ingredient.create'), {name, unit})
}

export const getIngredientById = async (id) => {
    return axios.get(route('ingredient.getById', id))
}

export const update = async (id, ingredient) => {
    return axios.put(route('ingredient.update', id), ingredient)
}
