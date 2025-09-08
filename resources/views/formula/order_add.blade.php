<h3
    class="p-2 pt-4 mb-2 rounded-t-lg items-center text-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
    {{ trans('display.formula_order_add') }}</h3>
<form class="space-y-3 form px-6 pb-6" action="#" id="kt_modal_add_formula_order_form" method="POST"
    action="javascript:;">
    <div class="fv-row">
        <label for="operation_order"
            class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.operation_order') }}</label>
        <input type="number" autocomplete="off" name="operation_order" id="operation_order"
            class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-teal-500 focus:border-teal-500 block w-full p-2.5"
            placeholder={{ trans('display.operation_order') }} required="" value="">
        <input type = "hidden" name="formula_id" id = "formula_id" value="1">
    </div>
    <div class="fv-row">
        <label for="value_formula_id1"
            class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.value_formula_id1') }}</label>
        <select aria-label="Select a Timezone" data-control="select2"
            data-placeholder="{{ trans('display.value_formula_id1') }}"
            class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-teal-500 focus:border-teal-500 block w-full p-2.5"
            placeholder={{ trans('display.value_formula_id1') }} required="" value="" id="value_formula_id1"
            name="value_formula_id1" placeholder="{{ trans('display.value_formula_id1') }}">
            <option value="">
                {{ trans('display.value_formula_id1') }}
            </option>
            @foreach ($formulaVariable as $type)
                <option value="{{ $type->id }}" {{ $type->id == $type->value_formula_id1 ? 'selected' : '' }}>
                    {{ $type->column_name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="fv-row mb-7">
        <label class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.operation_type') }}</label>
        <select aria-label="Select a Timezone" data-control="select2"
            data-placeholder="{{ trans('display.operation_type') }}"
            class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-teal-500 focus:border-teal-500 block w-full p-2.5"
            id="operation_type" name="operation_type" placeholder="{{ trans('display.operation_type') }}">
            <option value="">
                {{ trans('display.operation_type') }}
            </option>
            @foreach ($formulaOperation as $type)
                <option value="{{ $type->id }}">{{ $type->id == $type->operation_type ? 'selected' : '' }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="fv-row">
        <label for="value_formula_id2"
            class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.value_formula_id2') }}</label>
        <select aria-label="Select a Timezone" data-control="select2"
            data-placeholder="{{ trans('display.value_formula_id2') }}"
            class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-teal-500 focus:border-teal-500 block w-full p-2.5"
            placeholder={{ trans('display.value_formula_id2') }} required="" value="" id="value_formula_id2"
            name="value_formula_id2" placeholder="{{ trans('display.value_formula_id2') }}">
            <option value="">
                {{ trans('display.value_formula_id2') }}
            </option>
            @foreach ($formulaVariable as $type)
                <option value="{{ $type->id }}" {{ $type->id == $type->value_formula_id2 ? 'selected' : '' }}>
                    {{ $type->column_name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="flex gap-2 items-center">
        <button type="reset"
            class=" w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center"
            id="reset-button" data-kt-formula-add-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit"
            class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center"
            id="submit-button" data-kt-formula-edit-modal-action="submit">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>
<script src="{{ asset('js/typeahead.js') }}"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/typeahead.js/0.11.1/typeahead.bundle.min.js"></script>
