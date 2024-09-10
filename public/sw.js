

const CACHE_NAME = "offline-v1";
const filesToCache = [
    "/",
    "/dashboard",
    "/pos/sales",
    "/pos/sales/create",
    "/pos/purchase/sales_order/table",
    "/pos/purchase",
    "/pos/purchase/create",
    "pos/balance_sheet",
    "/report/valuation",
    "/pos/stock",
    "/pos/stock/vendor/purchase_order/stock_range",
    "/report/income",
    "/report/expenses",
    "/report/sales",
    "/report/daily_sales",
    "/report/transfers",
    "/report/category",
    "/report/purchase",
    "/report/general",
    "/pos/products",
    "/pos/transfers",
    "/pos/promotions",
    "/pos/defects",
    "/offline.html"
];

const preLoad = function () {
    return caches.open(CACHE_NAME).then(function (cache) {
        return cache.addAll(filesToCache);
    });
};

self.addEventListener("install", function (event) {
    event.waitUntil(preLoad());
});

const checkResponse = function (request) {
    return fetch(request).then(function (response) {
        if (response.status === 404) {
            throw new Error('Not found');
        }
        return response;
    });
};

const addToCache = function (request) {
    return caches.open(CACHE_NAME).then(function (cache) {
        return fetch(request).then(function (response) {
            if (response.ok) {
                cache.put(request, response.clone());
            }
            return response;
        }).catch(err => console.error(`Failed to cache ${request.url}:`, err));
    });
};

const returnFromCache = function (request) {
    return caches.open(CACHE_NAME).then(function (cache) {
        return cache.match(request).then(function (response) {
            return response || cache.match("/offline.html");
        });
    });
};

self.addEventListener("fetch", function (event) {
    if (event.request.method !== 'GET') return;

    event.respondWith(
        checkResponse(event.request).catch(function () {
            return returnFromCache(event.request);
        })
    );

    if (event.request.url.startsWith("http")) {
        event.waitUntil(addToCache(event.request));
    }
});

















// const preLoad = function () {
//     return caches.open("offline").then(function (cache) {
//         // caching index and important routes
//         return cache.addAll(filesToCache);
//     });
// };

// self.addEventListener("install", function (event) {
//     event.waitUntil(preLoad());
// });

// const filesToCache = [
//     // default
//     "/",
//     "/dashboard",

//     // Sales routes
//     "/pos/sales",
//     "/pos/sales/create",
//     "/pos/purchase/sales_order/table",

//     //purchase routes
//     "/pos/purchase",
//     "/pos/purchase/create",

//     //others
//     "/pos/products",
//     "/pos/transfers",
//     "/report/sales",
//     "/pos/promotions",
//     "/pos/defects",
//     "/offline.html",
// ];

// const checkResponse = function (request) {
//     return new Promise(function (fulfill, reject) {
//         fetch(request).then(function (response) {
//             if (response.status !== 404) {
//                 fulfill(response);
//             } else {
//                 reject();
//             }
//         }, reject);
//     });
// };

// const addToCache = function (request) {
//     return caches.open("offline").then(function (cache) {
//         return fetch(request).then(function (response) {
//             return cache.put(request, response);
//         });
//     });
// };

// const returnFromCache = function (request) {
//     return caches.open("offline").then(function (cache) {
//         return cache.match(request).then(function (matching) {
//             if (!matching || matching.status === 404) {
//                 return cache.match("offline.html");
//             } else {
//                 return matching;
//             }
//         });
//     });
// };

// self.addEventListener("fetch", function (event) {
//     event.respondWith(
//         checkResponse(event.request).catch(function () {
//             return returnFromCache(event.request);
//         })
//     );
//     if (!event.request.url.startsWith("http")) {
//         event.waitUntil(addToCache(event.request));
//     }
// });
