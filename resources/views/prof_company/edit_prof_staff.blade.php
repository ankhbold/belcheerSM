<h3 class="p-2 pt-4 rounded-t-lg text-center items-center text-base font-medium text-gray-50 border-b border-gray-300 bg-gradient-to-r from-lime-700 to-lime-900">Засварлах</h3>
<form class="space-y-3 form pb-4 px-6" action="#" id="prof-staff-edit-form" method="POST">
    <div class="items-center">
        <div class="fv-row w-full">
            <label for="last-name" class="block mb-2 text-sm font-medium text-gray-900">{{trans('display.general_first_name')}}</label>
            <input type="text" autocomplete="off" id="last-name" name="lastname" readonly class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="{{$staff_info->name}}" placeholder="Овог" />
        </div>
        <div class="fv-row w-full">
            <label for="first-name" class="block mt-2 mb-2 text-sm font-medium text-gray-900">{{trans('display.general_name')}}</label>
            <input type="text" autocomplete="off" id="first-name" name="firstname" readonly class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="{{$staff_info->first_name}}" placeholder="Нэр" />
        </div>
        <div class="fv-row w-full">
            <label for="person_register" class="block mt-2 mb-2 text-sm font-medium text-gray-900">{{trans('display.general_register')}}</label>
            <input type="text" autocomplete="off" id="person_register" name="person_register" readonly class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="{{$staff_info->person_register}}" placeholder="Регистр" />
        </div>
    <div class="fv-row w-full pb-1">
        <label for="position" class="block mt-2 mb-2 text-sm font-medium text-gray-900">{{trans('display.Position')}}</label>
        <select name="position_type_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5 w-full" id="position">
            <option value="" disable selected hidden>Албан тушаал сонгох</option>
            @foreach(@$positionCodeList as $position)
            <option value="{{@$position->id}}" {{@$position->id == $profStaff->position_type_id ? 'selected' : ''}}>{{@$position->name}}</option>
            @endforeach
        </select>
    </div>
    <div class="fv-row w-full">
        <div class="w-full">
            <label class="inline-block text-sm text-gray-600">{{trans('display.Select_User_Rights')}}</label>
            <div class="relative flex w-full">
                <select id="roles_id" name="roles_id" class="bg-white shadow border-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 focus:border-0 block w-full p-2.5" required="" value="">
                    <option value="" disabled selected hidden>{{trans('display.Choose_the_right')}}</option>
                    @foreach ($roles as $role)
                    <option value="{{ $role->role_id }}"{{@$role->role_id == $user->role ? 'selected' : ''}}>{{@$role->name}}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    </div>
    <div class="flex items-center gap-2 w-full">
        <button type="button" class="w-1/2 mt-2 text-black bg-slate-200 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center" data-kt-prof-staff-edit-detail-modal-action="cancel">{{trans('display.cancel')}}</button>
        <button type="submit" class="w-1/2 ml-1 text-white bg-lime-900 focus:ring-4 focus:outline-none focus:ring-lime-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center" data-kt-profStaff-edit-detail-modal-action="submit">{{trans('display.submit')}}</button>
    </div>
</form>
<script src="https://unpkg.com/alpinejs" defer></script>
<script>
    document.addEventListener("alpine:init", () => {
        Alpine.data("multiselect", () => ({
            style: {
                wrapper: "w-full relative"
                , select: "bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5 w-full"
                , menuWrapper: "w-full rounded-lg py-1.5 text-sm mt-1 shadow-lg absolute bg-white z-10"
                , menu: "max-h-52 overflow-y-auto"
                , textList: "overflow-x-hidden text-ellipsis grow whitespace-nowrap"
                , trigger: "px-2 py-2 rounded bg-neutral-200"
                , badge: "py-1.5 px-3 ml-2 rounded-full bg-neutral-100"
                , search: "px-3 py-2 w-full border border-gray-300 focus:ring-lime-500 focus:border-lime-500 pb-3 outline-0 mb-1 rounded"
                , optionGroupTitle: "px-3 py-2 text-neutral-400 uppercase font-bold text-xs sticky top-0 bg-white"
                , clearSearchBtn: "absolute p-3 right-0 top-1 text-neutral-600"
                , label: "hover:bg-neutral-50 cursor-pointer flex py-2 px-3"
            },

            icons: {
                times: '<svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-4 h-4"><g xmlns="http://www.w3.org/2000/svg" stroke="currentColor" stroke-linecap="round" stroke-width="2"><path d="M6 18L18 6M18 18L6 6"/></g></svg>'
                , arrowDown: '<svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-4 h-4"><path xmlns="http://www.w3.org/2000/svg" stroke-linecap="round" stroke-width="2" d="M5 10l7 7 7-7"/></svg>'
            },

            init() {
                const style = this.style;

                const originalSelect = this.$el;
                originalSelect.classList.add("hidden");

                const wrapper = document.createElement("div");
                wrapper.className = style.wrapper;
                wrapper.setAttribute("x-data", "newSelect");

                const newSelect = document.createElement("div");
                newSelect.className = style.select;
                newSelect.setAttribute("x-bind", "selectTrigger");

                const textList = document.createElement("span");
                textList.className = style.textList;

                const countBadge = document.createElement("span");
                countBadge.className = style.badge;
                countBadge.setAttribute("x-bind", "countBadge");

                newSelect.append(textList);
                newSelect.append(countBadge);

                const menuWrapper = document.createElement("div");
                menuWrapper.className = style.menuWrapper;
                menuWrapper.setAttribute("x-bind", "selectMenu");

                const menu = document.createElement("div");
                menu.className = style.menu;

                const search = document.createElement("input");
                search.className = style.search;
                search.setAttribute("x-bind", "search");
                search.setAttribute("placeholder", "Хайх");

                const clearSearchBtn = document.createElement("button");
                clearSearchBtn.className = style.clearSearchBtn;
                clearSearchBtn.setAttribute("x-bind", "clearSearchBtn");
                clearSearchBtn.innerHTML = this.icons.times;

                menuWrapper.append(search);
                menuWrapper.append(menu);
                menuWrapper.append(clearSearchBtn);

                originalSelect.parentNode.insertBefore(
                    wrapper
                    , originalSelect.nextSibling
                );

                const itemGroups = originalSelect.querySelectorAll("optgroup");

                if (itemGroups.length > 0) {
                    itemGroups.forEach((itemGroup) => processItems(itemGroup));
                } else {
                    processItems(originalSelect);
                }

                function processItems(parent) {
                    const items = parent.querySelectorAll("option");
                    const subMenu = document.createElement("ul");
                    const groupName = parent.getAttribute("label") || null;

                    if (groupName) {
                        const groupTitle = document.createElement("h5");
                        groupTitle.className = style.optionGroupTitle;
                        groupTitle.innerText = groupName;
                        groupTitle.setAttribute("x-bind", "groupTitle");
                        menu.appendChild(groupTitle);
                    }

                    items.forEach((item) => {
                        const li = document.createElement("li");
                        li.setAttribute("x-bind", "listItem");

                        const checkBox = document.createElement("input");
                        checkBox.classList.add("mr-3", "mt-1", "focus:ring-lime-500", "focus:border-lime-500", "focus:text-lime-500", "rounded", "text-lime-500");
                        checkBox.type = "checkbox";
                        checkBox.value = item.value;
                        checkBox.id = originalSelect.name + "_" + item.value;

                        const label = document.createElement("label");
                        label.className = style.label;
                        label.setAttribute("for", checkBox.id);
                        label.innerText = item.innerText;

                        checkBox.setAttribute("x-bind", "checkBox");

                        if (item.hasAttribute("selected")) {
                            checkBox.checked = true;
                        }
                        label.prepend(checkBox);
                        li.append(label);
                        subMenu.appendChild(li);
                    });
                    menu.appendChild(subMenu);
                }

                wrapper.appendChild(newSelect);
                wrapper.appendChild(menuWrapper);

                Alpine.data("newSelect", () => ({
                    open: false
                    , showCountBadge: false
                    , items: []
                    , selectedItems: []
                    , filterBy: ""
                    , init() {
                        this.regenerateTextItems();
                    },

                    regenerateTextItems() {
                        this.selectedItems = [];
                        this.items.forEach((item) => {
                            const checkbox = item.querySelector("input[type=checkbox]");
                            const text = item.querySelector("label").innerText;
                            if (checkbox.checked) {
                                this.selectedItems.push(text);
                            }
                        });

                        if (this.selectedItems.length > 1) {
                            this.showCountBadge = true;
                        } else {
                            this.showCountBadge = false;
                        }

                        if (this.selectedItems.length === 0) {
                            textList.innerHTML = '<span class="text-neutral-400">Сонгох</span>';
                        } else {
                            textList.innerText = this.selectedItems.join(", ");
                        }
                    },

                    selectTrigger: {
                        ["@click"]() {
                            this.open = !this.open;

                            if (this.open) {
                                this.$nextTick(() =>
                                    this.$root.querySelector("input[x-bind=search]").focus()
                                );
                            }
                        }
                    }
                    , selectMenu: {
                        ["x-show"]() {
                            return this.open;
                        }
                        , ["x-transition"]() {}
                        , ["@keydown.escape.window"]() {
                            this.open = false;
                        }
                        , ["@click.away"]() {
                            this.open = false;
                        }
                        , ["x-init"]() {
                            this.items = this.$el.querySelectorAll("li");
                            this.regenerateTextItems();
                        }
                    }
                    , checkBox: {
                        ["@change"]() {
                            const checkBox = this.$el;

                            if (checkBox.checked) {
                                originalSelect
                                    .querySelector("option[value='" + checkBox.value + "']")
                                    .setAttribute("selected", true);
                            } else {
                                originalSelect
                                    .querySelector("option[value='" + checkBox.value + "']")
                                    .removeAttribute("selected");
                            }
                            this.regenerateTextItems();
                        }
                    }
                    , countBadge: {
                        ["x-show"]() {
                            return this.showCountBadge;
                        }
                        , ["x-text"]() {
                            return this.selectedItems.length;
                        }
                    }
                    , search: {
                        ["@keydown.escape.stop"]() {
                            this.filterBy = "";
                            this.$el.blur();
                        }
                        , ["@keyup"]() {
                            this.filterBy = this.$el.value;
                        }
                        , ["x-model"]() {
                            return this.filterBy;
                        }
                    }
                    , clearSearchBtn: {
                        ["@click"]() {
                            this.filterBy = "";
                        }
                        , ["x-show"]() {
                            return this.filterBy.length > 0;
                        }
                    }
                    , listItem: {
                        ["x-show"]() {
                            return (
                                this.filterBy === "" ||
                                this.$el.innerText
                                .toLowerCase()
                                .startsWith(this.filterBy.toLowerCase())
                            );
                        }
                    }
                    , groupTitle: {
                        ["x-show"]() {
                            if (this.filterBy === "") return true;

                            let atLeastOneItemIsShown = false;

                            this.$el.nextElementSibling
                                .querySelectorAll("li")
                                .forEach((item) => {
                                    console.log(this.filterBy);
                                    if (
                                        item.innerText
                                        .toLowerCase()
                                        .startsWith(this.filterBy.toLowerCase())
                                    )
                                        atLeastOneItemIsShown = true;
                                });
                            return atLeastOneItemIsShown;
                        }
                    }
                }));
            }
        }));
    });

</script>
