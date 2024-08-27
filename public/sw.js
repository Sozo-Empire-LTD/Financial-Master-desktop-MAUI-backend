const preLoad = function () {
    return caches.open("offline").then(function (cache) {
        // caching index and important routes
        return cache.addAll(filesToCache);
    });
};

self.addEventListener("install", function (event) {
    event.waitUntil(preLoad());
});

const filesToCache = [
    // default
    "/",
    "/dashboard",

    // Sales routes
    "/pos/sales",
    "/pos/sales/create",
    "/pos/purchase/sales_order/table",

    //purchase routes
    "/pos/purchase",
    "/pos/purchase/create",

    //others
    "/pos/products",
    "/pos/transfers",
    "/report/sales",
    "/pos/promotions",
    "/pos/defects",
    "/offline.html",
];

const checkResponse = function (request) {
    return new Promise(function (fulfill, reject) {
        fetch(request, { redirect: 'follow' })
            .then(function (response) {
                if (response.redirected) {
                    console.warn('Redirected to:', response.url);
                }
                if (response.status !== 404) {
                    fulfill(response);
                } else {
                    reject();
                }
            }, reject);
    });
};


const addToCache = function (request) {
    return caches.open("offline").then(function (cache) {
        return fetch(request).then(function (response) {
            return cache.put(request, response);
        });
    });
};

const returnFromCache = function (request) {
    return caches.open("offline").then(function (cache) {
        return cache.match(request).then(function (matching) {
            if (!matching || matching.status === 404) {
                return cache.match("offline.html");
            } else {
                return matching;
            }
        });
    });
};

self.addEventListener("fetch", function (event) {
    event.respondWith(
        checkResponse(event.request).catch(function () {
            return returnFromCache(event.request);
        }).catch(function () {
            return caches.match("offline.html");
        })
    );

    if (!event.request.url.startsWith("http")) {
        event.waitUntil(addToCache(event.request));
    }
});

