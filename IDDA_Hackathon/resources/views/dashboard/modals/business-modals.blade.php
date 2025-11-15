<!-- Add B2B Company Modal -->
<div id="addB2BModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 modal-overlay">
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 w-full max-w-md">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-white text-lg font-semibold">Add B2B Company</h3>
            <button onclick="closeAddB2BModal()" class="text-slate-400 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <form id="b2bForm" onsubmit="event.preventDefault(); saveB2BCompany();">
            <div class="space-y-4">
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Company Name</label>
                    <input type="text" name="name" required
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500" />
                </div>
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Category</label>
                    <input type="text" name="category" required
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500" />
                </div>
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Type</label>
                    <select name="type" required
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500">
                        <option value="">Select Type</option>
                        <option value="Client">Client</option>
                        <option value="Partner">Partner</option>
                        <option value="Vendor">Vendor</option>
                        <option value="Supplier">Supplier</option>
                    </select>
                </div>
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Contact Person</label>
                    <input type="text" name="contact" required
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500" />
                </div>
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Email</label>
                    <input type="email" name="email" required
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500" />
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeAddB2BModal()"
                    class="flex-1 px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg transition-colors">
                    Cancel
                </button>
                <button type="submit"
                    class="flex-1 px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors">
                    Add Company
                </button>
            </div>
        </form>
    </div>
</div>

<!-- New Order Modal -->
<div id="newOrderModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 modal-overlay">
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 w-full max-w-md">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-white text-lg font-semibold">New Order</h3>
            <button onclick="closeNewOrderModal()" class="text-slate-400 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <form id="orderForm" onsubmit="event.preventDefault(); saveOrder();">
            <div class="space-y-4">
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Customer</label>
                    <input type="text" name="customer" required
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500" />
                </div>
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Product</label>
                    <input type="text" name="product" required
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500" />
                </div>
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Amount</label>
                    <input type="text" name="amount" required
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500" />
                </div>
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Status</label>
                    <select name="status" required
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500">
                        <option value="Pending">Pending</option>
                        <option value="Processing">Processing</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeNewOrderModal()"
                    class="flex-1 px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg transition-colors">
                    Cancel
                </button>
                <button type="submit"
                    class="flex-1 px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors">
                    Create Order
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Add Product Modal -->
<div id="addProductModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 modal-overlay">
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 w-full max-w-md">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-white text-lg font-semibold">Add Product</h3>
            <button onclick="closeAddProductModal()" class="text-slate-400 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <form id="productForm" onsubmit="event.preventDefault(); saveProduct();">
            <div class="space-y-4">
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Product Name</label>
                    <input type="text" name="name" required
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500" />
                </div>
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Category</label>
                    <select name="category" required
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500">
                        <option value="">Select Category</option>
                        <option value="Software">Software</option>
                        <option value="Cloud Services">Cloud Services</option>
                        <option value="Services">Services</option>
                    </select>
                </div>
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Price</label>
                    <input type="text" name="price" required
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500" />
                </div>
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Stock</label>
                    <input type="number" name="stock" required
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500" />
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeAddProductModal()"
                    class="flex-1 px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg transition-colors">
                    Cancel
                </button>
                <button type="submit"
                    class="flex-1 px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors">
                    Add Product
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Filter Sales Report Modal -->
<div id="filterSalesModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 modal-overlay">
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 w-full max-w-md">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-white text-lg font-semibold">Filter Sales Report</h3>
            <button onclick="closeFilterSalesModal()" class="text-slate-400 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <form id="salesFilterForm" onsubmit="event.preventDefault(); applySalesFilter();">
            <div class="space-y-4">
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Date From</label>
                    <input type="date" name="dateFrom"
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500" />
                </div>
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Date To</label>
                    <input type="date" name="dateTo"
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500" />
                </div>
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Category</label>
                    <select name="category"
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500">
                        <option value="">All Categories</option>
                        <option value="Software">Software</option>
                        <option value="Cloud Services">Cloud Services</option>
                        <option value="Services">Services</option>
                    </select>
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeFilterSalesModal()"
                    class="flex-1 px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg transition-colors">
                    Cancel
                </button>
                <button type="submit"
                    class="flex-1 px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors">
                    Apply Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Change Password Modal -->
<div id="changePasswordModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 modal-overlay">
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 w-full max-w-md">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-white text-lg font-semibold">Change Password</h3>
            <button onclick="closeChangePasswordModal()" class="text-slate-400 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <form id="passwordForm" onsubmit="event.preventDefault(); changePassword();">
            <div class="space-y-4">
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Current Password</label>
                    <input type="password" name="currentPassword" required
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500" />
                </div>
                <div>
                    <label class="block text-slate-300 text-sm mb-2">New Password</label>
                    <input type="password" name="newPassword" required
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500" />
                </div>
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Confirm New Password</label>
                    <input type="password" name="confirmPassword" required
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500" />
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeChangePasswordModal()"
                    class="flex-1 px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg transition-colors">
                    Cancel
                </button>
                <button type="submit"
                    class="flex-1 px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors">
                    Change Password
                </button>
            </div>
        </form>
    </div>
</div>

<!-- New Request Modal -->
<div id="newRequestModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 modal-overlay">
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 w-full max-w-md">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-white text-lg font-semibold">New Partnership Request</h3>
            <button onclick="closeNewRequestModal()" class="text-slate-400 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <form id="requestForm" onsubmit="event.preventDefault(); saveRequest();">
            <div class="space-y-4">
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Company Name</label>
                    <input type="text" name="company" required
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500" />
                </div>
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Request Type</label>
                    <select name="type" required
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500">
                        <option value="">Select Type</option>
                        <option value="Partnership">Partnership</option>
                        <option value="Collaboration">Collaboration</option>
                    </select>
                </div>
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Category</label>
                    <input type="text" name="category" required
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500" />
                </div>
                <div>
                    <label class="block text-slate-300 text-sm mb-2">Message</label>
                    <textarea name="message" rows="4" required
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500"></textarea>
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeNewRequestModal()"
                    class="flex-1 px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg transition-colors">
                    Cancel
                </button>
                <button type="submit"
                    class="flex-1 px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors">
                    Send Request
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Company Details Modal -->
<div id="companyDetailsModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 modal-overlay overflow-y-auto py-8">
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 w-full max-w-2xl my-auto">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-white text-xl font-semibold">Company Details</h3>
            <button onclick="closeCompanyDetailsModal()" class="text-slate-400 hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        
        <div class="space-y-6" id="companyDetailsContent">
            <!-- Company Header -->
            <div class="flex items-start gap-4 pb-6 border-b border-slate-800">
                <div id="companyInitials" class="w-20 h-20 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-2xl flex-shrink-0">
                    TC
                </div>
                <div class="flex-1">
                    <h4 id="companyName" class="text-white text-2xl font-bold mb-2">Company Name</h4>
                    <p id="companyCategory" class="text-slate-400 text-sm mb-3">Category</p>
                    <div class="flex items-center gap-2 flex-wrap">
                        <span id="companyType" class="px-3 py-1 rounded-md text-xs bg-blue-500/20 text-blue-400 border border-blue-500/30">Type</span>
                        <span id="companyStatus" class="px-3 py-1 rounded-md text-xs bg-green-500/20 text-green-400 border border-green-500/30">Status</span>
                        <span id="companySuccessRating" class="px-3 py-1 rounded-md text-xs border flex items-center gap-1">
                            <span id="companySuccessIcon"></span>
                            <span id="companySuccessText">Rating</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div>
                <h5 class="text-white font-semibold mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    About Company
                </h5>
                <p id="companyDescription" class="text-slate-300 text-sm leading-relaxed">Description will appear here</p>
            </div>

            <!-- Key Metrics -->
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-slate-800/50 rounded-lg p-4">
                    <div class="flex items-center gap-3 mb-2">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-slate-400 text-xs">Total Amount</span>
                    </div>
                    <p id="companyAmount" class="text-white text-lg font-semibold">$0</p>
                </div>
                <div class="bg-slate-800/50 rounded-lg p-4">
                    <div class="flex items-center gap-3 mb-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span class="text-slate-400 text-xs">Projects</span>
                    </div>
                    <p id="companyProjects" class="text-white text-lg font-semibold">0 projects</p>
                </div>
                <div class="bg-slate-800/50 rounded-lg p-4">
                    <div class="flex items-center gap-3 mb-2">
                        <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span class="text-slate-400 text-xs">Employees</span>
                    </div>
                    <p id="companyEmployees" class="text-white text-lg font-semibold">-</p>
                </div>
                <div class="bg-slate-800/50 rounded-lg p-4">
                    <div class="flex items-center gap-3 mb-2">
                        <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span class="text-slate-400 text-xs">Founded</span>
                    </div>
                    <p id="companyFounded" class="text-white text-lg font-semibold">-</p>
                </div>
            </div>

            <!-- Contact Information -->
            <div>
                <h5 class="text-white font-semibold mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Contact Information
                </h5>
                <div class="space-y-3">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-slate-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <div>
                            <p class="text-slate-400 text-xs mb-1">Contact Person</p>
                            <p id="companyContact" class="text-white text-sm">-</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-slate-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <div>
                            <p class="text-slate-400 text-xs mb-1">Email</p>
                            <a id="companyEmail" href="#" class="text-pink-400 text-sm hover:text-pink-300">-</a>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-slate-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <div>
                            <p class="text-slate-400 text-xs mb-1">Phone</p>
                            <a id="companyPhone" href="#" class="text-white text-sm hover:text-pink-400">-</a>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-slate-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <div>
                            <p class="text-slate-400 text-xs mb-1">Address</p>
                            <p id="companyAddress" class="text-white text-sm">-</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-slate-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                        </svg>
                        <div>
                            <p class="text-slate-400 text-xs mb-1">Website</p>
                            <a id="companyWebsite" href="#" target="_blank" class="text-pink-400 text-sm hover:text-pink-300">-</a>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-slate-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <div>
                            <p class="text-slate-400 text-xs mb-1">Since</p>
                            <p id="companySince" class="text-white text-sm">-</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex gap-3 mt-6 pt-6 border-t border-slate-800">
            <button onclick="closeCompanyDetailsModal()"
                class="w-full px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg transition-colors">
                Close
            </button>
        </div>
    </div>
</div>

<!-- New Announcement Modal -->
<div id="newAnnouncementModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 modal-overlay">
    <div class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-gray-900 dark:text-white text-lg font-semibold">Yeni Məhsul Elanı</h3>
            <button onclick="closeNewAnnouncementModal()" class="text-gray-600 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <form id="announcementForm" onsubmit="event.preventDefault(); saveAnnouncement();">
            <div class="space-y-4">
                <div>
                    <label class="block text-gray-700 dark:text-slate-300 text-sm mb-2">Məhsul Adı <span class="text-red-500">*</span></label>
                    <input type="text" name="product" required
                        class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500"
                        placeholder="Məhsulun adını daxil edin" />
                </div>
                <div>
                    <label class="block text-gray-700 dark:text-slate-300 text-sm mb-2">Kateqoriya <span class="text-red-500">*</span></label>
                    <select name="category" required
                        class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500">
                        <option value="">Kateqoriya seçin</option>
                        <option value="Software">Software</option>
                        <option value="Hardware">Hardware</option>
                        <option value="Services">Services</option>
                        <option value="Consulting">Consulting</option>
                        <option value="Other">Digər</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 dark:text-slate-300 text-sm mb-2">Təsvir <span class="text-red-500">*</span></label>
                    <textarea name="description" required rows="4"
                        class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 resize-none"
                        placeholder="Məhsul haqqında ətraflı məlumat"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 dark:text-slate-300 text-sm mb-2">Qiymət <span class="text-red-500">*</span></label>
                        <input type="text" name="price" required
                            class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500"
                            placeholder="Məs: $1,000 və ya Custom" />
                    </div>
                    <div>
                        <label class="block text-gray-700 dark:text-slate-300 text-sm mb-2">Şirkət Adı</label>
                        <input type="text" name="company" 
                            class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500"
                            placeholder="Şirkətin adı (avtomatik doldurulacaq)" />
                    </div>
                </div>
                <div>
                    <label class="block text-gray-700 dark:text-slate-300 text-sm mb-2">Əlaqə Məlumatları</label>
                    <div class="grid grid-cols-2 gap-4">
                        <input type="email" name="contact_email"
                            class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500"
                            placeholder="Email" />
                        <input type="tel" name="contact_phone"
                            class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500"
                            placeholder="Telefon" />
                    </div>
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeNewAnnouncementModal()"
                    class="flex-1 px-4 py-2 bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 text-gray-900 dark:text-white rounded-lg transition-colors">
                    Ləğv et
                </button>
                <button type="submit"
                    class="flex-1 px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors">
                    Elan Et
                </button>
            </div>
        </form>
    </div>
</div>

<!-- New Feedback Modal -->
<div id="newFeedbackModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 modal-overlay">
    <div class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-gray-900 dark:text-white text-lg font-semibold">Yeni Feedback</h3>
            <button onclick="closeNewFeedbackModal()" class="text-gray-600 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <form id="feedbackForm" onsubmit="event.preventDefault(); saveFeedback();">
            <div class="space-y-4">
                <div>
                    <label class="block text-gray-700 dark:text-slate-300 text-sm mb-2">Elan Seçin <span class="text-red-500">*</span></label>
                    <select name="announcement_id" id="announcementSelect" required
                        class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500">
                        <option value="">Elan seçin</option>
                        @foreach ($productAnnouncements as $announcement)
                            <option value="{{ $announcement['id'] }}">{{ $announcement['product'] }} - {{ $announcement['company'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 dark:text-slate-300 text-sm mb-2">Reytinq <span class="text-red-500">*</span></label>
                    <div class="star-rating flex items-center gap-1 mb-2">
                        @for ($i = 1; $i <= 5; $i++)
                            <button type="button" onclick="selectRating({{ $i }})"
                                class="star-btn w-8 h-8 text-gray-300 dark:text-slate-600 hover:text-yellow-400 transition-colors focus:outline-none">
                                <svg fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </button>
                        @endfor
                    </div>
                    <input type="hidden" id="selectedRating" name="rating" value="0" required>
                    <p class="text-xs text-gray-500 dark:text-slate-500">Ulduzlara klikləyərək reytinq verin</p>
                </div>
                <div>
                    <label class="block text-gray-700 dark:text-slate-300 text-sm mb-2">Şərh <span class="text-red-500">*</span></label>
                    <textarea name="comment" required rows="5"
                        class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 resize-none"
                        placeholder="Məhsul və ya xidmət haqqında rəyinizi yazın..."></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 dark:text-slate-300 text-sm mb-2">Adınız</label>
                        <input type="text" name="user_name"
                            class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500"
                            placeholder="Adınız" />
                    </div>
                    <div>
                        <label class="block text-gray-700 dark:text-slate-300 text-sm mb-2">Şirkət Adı</label>
                        <input type="text" name="user_company"
                            class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500"
                            placeholder="Şirkətin adı" />
                    </div>
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeNewFeedbackModal()"
                    class="flex-1 px-4 py-2 bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 text-gray-900 dark:text-white rounded-lg transition-colors">
                    Ləğv et
                </button>
                <button type="submit"
                    class="flex-1 px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors">
                    Feedback Göndər
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Announcement Details Modal -->
<div id="announcementDetailsModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 modal-overlay">
    <div class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-6 w-full max-w-3xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-gray-900 dark:text-white text-lg font-semibold">Elan Detalları</h3>
            <button onclick="closeAnnouncementDetailsModal()" class="text-gray-600 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        
        <div class="space-y-6">
            <div class="flex items-start gap-4">
                <div id="detailCompanyInitials"
                    class="w-16 h-16 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-gray-900 dark:text-white font-semibold text-xl flex-shrink-0">
                    CO
                </div>
                <div class="flex-1">
                    <h4 id="detailCompany" class="text-gray-900 dark:text-white text-xl font-semibold mb-1">Company Name</h4>
                    <p id="detailProduct" class="text-gray-700 dark:text-slate-300 text-lg mb-2">Product Name</p>
                    <span id="detailStatus" class="inline-block px-3 py-1 rounded-md text-xs">Active</span>
                </div>
            </div>
            
            <div>
                <h5 class="text-gray-900 dark:text-white font-semibold mb-2">Təsvir</h5>
                <p id="detailDescription" class="text-gray-700 dark:text-slate-300 text-sm leading-relaxed">Description</p>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600 dark:text-slate-400 text-xs mb-1">Qiymət</p>
                    <p id="detailPrice" class="text-gray-900 dark:text-white font-semibold">$0</p>
                </div>
                <div>
                    <p class="text-gray-600 dark:text-slate-400 text-xs mb-1">Kateqoriya</p>
                    <p id="detailCategory" class="text-gray-900 dark:text-white font-semibold">Category</p>
                </div>
                <div>
                    <p class="text-gray-600 dark:text-slate-400 text-xs mb-1">Tarix</p>
                    <p id="detailDate" class="text-gray-900 dark:text-white font-semibold">Date</p>
                </div>
                <div>
                    <p class="text-gray-600 dark:text-slate-400 text-xs mb-1">Elan ID</p>
                    <p id="detailAnnouncementId" class="text-gray-900 dark:text-white font-semibold">#ID</p>
                </div>
            </div>
            
            <div class="flex items-center gap-6 pt-4 border-t border-gray-200 dark:border-slate-800">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-gray-600 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <span class="text-sm text-gray-700 dark:text-slate-300">
                        <span id="detailViews">0</span> baxış
                    </span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-gray-600 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                    <span class="text-sm text-gray-700 dark:text-slate-300">
                        <span id="detailInterests">0</span> maraq
                    </span>
                </div>
            </div>
        </div>
        
        <div class="flex gap-3 mt-6 pt-6 border-t border-gray-200 dark:border-slate-800">
            <button onclick="closeAnnouncementDetailsModal()"
                class="flex-1 px-4 py-2 bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 text-gray-900 dark:text-white rounded-lg transition-colors">
                Bağla
            </button>
            <button onclick="shareAnnouncement(document.getElementById('detailAnnouncementId').textContent)"
                class="flex-1 px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg transition-colors">
                Paylaş
            </button>
        </div>
    </div>
</div>

<!-- Feedback Details Modal -->
<div id="feedbackDetailsModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 modal-overlay">
    <div class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-6 w-full max-w-3xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-gray-900 dark:text-white text-lg font-semibold">Feedback Detalları</h3>
            <button onclick="closeFeedbackDetailsModal()" class="text-gray-600 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        
        <div class="space-y-6">
            <div class="flex items-start gap-4">
                <div id="feedbackDetailInitials"
                    class="w-16 h-16 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-gray-900 dark:text-white font-semibold text-xl flex-shrink-0">
                    U
                </div>
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-1">
                        <h4 id="feedbackDetailUser" class="text-gray-900 dark:text-white text-xl font-semibold">User Name</h4>
                        <span id="feedbackDetailVerified" class="hidden">
                            <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20" title="Təsdiqlənmiş">
                                <path fill-rule="evenodd"
                                    d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                        </span>
                    </div>
                    <p id="feedbackDetailCompany" class="text-gray-600 dark:text-slate-400 text-sm mb-2">Company Name</p>
                    <div class="detail-rating flex items-center gap-1">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg class="w-5 h-5 star text-gray-300 dark:text-slate-600" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        @endfor
                    </div>
                </div>
            </div>
            
            <div>
                <h5 class="text-gray-900 dark:text-white font-semibold mb-2">Məhsul</h5>
                <p class="text-gray-700 dark:text-slate-300 text-sm">
                    <span id="feedbackDetailProduct">Product</span> - 
                    <span id="feedbackDetailAnnouncementCompany">Company</span>
                </p>
            </div>
            
            <div>
                <h5 class="text-gray-900 dark:text-white font-semibold mb-2">Şərh</h5>
                <p id="feedbackDetailComment" class="text-gray-700 dark:text-slate-300 text-sm leading-relaxed">Comment</p>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600 dark:text-slate-400 text-xs mb-1">Tarix</p>
                    <p id="feedbackDetailDate" class="text-gray-900 dark:text-white font-semibold">Date</p>
                </div>
                <div>
                    <p class="text-gray-600 dark:text-slate-400 text-xs mb-1">Feedback ID</p>
                    <p id="feedbackDetailId" class="text-gray-900 dark:text-white font-semibold">#ID</p>
                </div>
            </div>
        </div>
        
        <div class="flex gap-3 mt-6 pt-6 border-t border-gray-200 dark:border-slate-800">
            <button onclick="closeFeedbackDetailsModal()"
                class="flex-1 px-4 py-2 bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 text-gray-900 dark:text-white rounded-lg transition-colors">
                Bağla
            </button>
            <button onclick="replyToFeedback(document.getElementById('feedbackDetailId').textContent)"
                class="flex-1 px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-colors">
                Cavab Ver
            </button>
        </div>
    </div>
</div>

<!-- Feedback Reply Modal -->
<div id="feedbackReplyModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 modal-overlay">
    <div class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-6 w-full max-w-2xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-gray-900 dark:text-white text-lg font-semibold">Feedback-ə Cavab</h3>
            <button onclick="closeFeedbackReplyModal()" class="text-gray-600 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <form id="feedbackReplyForm" onsubmit="event.preventDefault(); sendFeedbackReply();">
            <input type="hidden" id="replyFeedbackId" name="feedback_id" value="">
            <div class="space-y-4">
                <div>
                    <label class="block text-gray-700 dark:text-slate-300 text-sm mb-2">Cavab <span class="text-red-500">*</span></label>
                    <textarea name="reply" required rows="5"
                        class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 resize-none"
                        placeholder="Feedback-ə cavabınızı yazın..."></textarea>
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeFeedbackReplyModal()"
                    class="flex-1 px-4 py-2 bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 text-gray-900 dark:text-white rounded-lg transition-colors">
                    Ləğv et
                </button>
                <button type="submit"
                    class="flex-1 px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors">
                    Cavab Göndər
                </button>
            </div>
        </form>
    </div>
</div>

