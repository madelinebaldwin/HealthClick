document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("[data-password-toggle]").forEach((toggle) => {
        const passwordInput = document.getElementById(
            toggle.dataset.passwordToggle,
        );

        if (!passwordInput) return;

        const updateToggle = () => {
            const isVisible = passwordInput.type === "text";
            toggle.classList.toggle("is-visible", isVisible);
            toggle.setAttribute(
                "aria-label",
                isVisible ? "Hide password" : "Show password",
            );
            toggle.setAttribute("aria-pressed", String(isVisible));
        };

        toggle.addEventListener("click", () => {
            passwordInput.type =
                passwordInput.type === "text" ? "password" : "text";
            updateToggle();
        });

        updateToggle();
    });

    document
        .querySelectorAll('input[type="password"][aria-describedby]')
        .forEach((passwordInput) => {
            const ruleList = passwordInput
                .getAttribute("aria-describedby")
                .split(/\s+/)
                .map((id) => document.getElementById(id))
                .find((element) => element?.querySelector("[data-rule]"));

            if (!ruleList) return;

            const rules = {
                length: (value) => value.length >= 8,
                uppercase: (value) => /[A-Z]/.test(value),
                lowercase: (value) => /[a-z]/.test(value),
                number: (value) => /\d/.test(value),
                special: (value) => /[^A-Za-z0-9]/.test(value),
            };

            const updateRules = () => {
                Object.entries(rules).forEach(([rule, passes]) => {
                    const ruleItem = ruleList.querySelector(
                        `[data-rule="${rule}"]`,
                    );
                    const isValid = passes(passwordInput.value);

                    ruleItem?.classList.toggle("is-valid", isValid);
                    ruleItem?.setAttribute(
                        "aria-label",
                        `${isValid ? "Met" : "Not met"}: ${ruleItem.textContent}`,
                    );
                });
            };

            passwordInput.addEventListener("input", updateRules);
            updateRules();
        });
});
