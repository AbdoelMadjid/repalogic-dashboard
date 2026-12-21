(()=>{
    var e = document.documentElement,
        i = sessionStorage.getItem("__THEME_CONFIG__");
    const t = "ltr", a = "modern", d = "light", r = "fluid", s = "fixed", o = "default", n = !0, u = "light", b = "gradient";
    
    function l() {
        return window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
    }

    const baseDefault = {
        "dir": t,
        "skin": a,
        "theme": d,
        "width": r,
        "position": s,
        "orientation": "vertical",
        "sidenav-size": o,
        "sidenav-user": n,
        "topbar-color": u,
        "sidenav-color": b,
        "_v": 3
    };

    window.initialDefaultConfig = structuredClone(baseDefault);
    window.defaultConfig = structuredClone(baseDefault);

    var c = {
        skin: e.getAttribute("data-skin") || a,
        theme: "system" === e.getAttribute("data-bs-theme") ? l() : e.getAttribute("data-bs-theme") || ("system" === d ? l() : d),
        "topbar-color": e.getAttribute("data-topbar-color") || u,
        "sidenav-color": e.getAttribute("data-menu-color") || b,
        "sidenav-size": e.getAttribute("data-sidenav-size") || o,
        "sidenav-user": e.hasAttribute("data-sidenav-user") ? e.getAttribute("data-sidenav-user") !== "false" : n,
        position: e.getAttribute("data-layout-position") || s,
        width: e.getAttribute("data-layout-width") || r,
        dir: e.getAttribute("dir") || t,
        "_v": 3
    };

    if (i) {
        try {
            var parsed = JSON.parse(i);
            if (!parsed._v || parsed._v < 3) {
                if (parsed["sidenav-color"] === "dark") {
                    parsed["sidenav-color"] = "gradient";
                }
                if (!parsed.skin || parsed.skin === "default") {
                    parsed.skin = "modern";
                }
                parsed._v = 3;
                i = JSON.stringify(parsed);
                sessionStorage.setItem("__THEME_CONFIG__", i);
            }
        } catch (err) {}
    }

    i = i ? JSON.parse(i) : c;
    window.config = i;

    e.setAttribute("data-skin", i.skin || a);
    e.setAttribute("data-bs-theme", "system" === i.theme ? l() : (i.theme || d));
    e.setAttribute("data-menu-color", i["sidenav-color"] || b);
    e.setAttribute("data-topbar-color", i["topbar-color"] || u);
    e.setAttribute("data-layout-width", i.width || r);
    e.setAttribute("data-layout-position", i.position || s);
    e.setAttribute("dir", i.dir || t);

    if (i["sidenav-size"]) {
        let size = i["sidenav-size"];
        if (window.innerWidth <= 991) {
            size = "offcanvas";
        }
        e.setAttribute("data-sidenav-size", size);
    }

    // Apply the desktop sidebar immediately when the viewport crosses back
    // from mobile, even if the current page was opened from the mobile tab bar.
    let wasMobileViewport = window.innerWidth <= 991;
    window.addEventListener("resize", () => {
        const isDesktopViewport = window.innerWidth > 991;
        if (!wasMobileViewport && !isDesktopViewport) {
            wasMobileViewport = true;
            return;
        }
        if (wasMobileViewport && isDesktopViewport) {
            const currentConfig = window.config || i;
            if (currentConfig["sidenav-size"] === "offcanvas") {
                currentConfig["sidenav-size"] = "default";
                try {
                    sessionStorage.setItem("__THEME_CONFIG__", JSON.stringify(currentConfig));
                } catch (err) {}
            }
            e.setAttribute("data-sidenav-size", currentConfig["sidenav-size"] || "default");
            e.classList.remove("sidebar-enable");
            document.getElementById("custom-backdrop")?.remove();
            document.body.style.overflow = "";
            document.body.style.paddingRight = "";
        }
        wasMobileViewport = !isDesktopViewport;
    });
    
    if (!0 === i["sidenav-user"] || "true" === i["sidenav-user"]) {
        e.setAttribute("data-sidenav-user", "true");
    } else {
        e.removeAttribute("data-sidenav-user");
    }
})();
