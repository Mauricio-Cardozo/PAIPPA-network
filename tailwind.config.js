import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
    ],

    theme: {
        extend: {
            colors: {
                paippa: {
                    // Verde de las acciones; los azules salen del logo del instituto.
                    green: "#2F7D32",
                    marino: "#1F124A",
                    azul: "#22688A",
                    cielo: "#EAF3F7",
                    linea: "#D3E0E7",
                    tinta: "#26304A",
                    gris: "#56637A",
                    white: "#FFFFFF",
                },
            },
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
                titulo: ["Archivo", ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
