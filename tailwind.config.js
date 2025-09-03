module.exports = {
    content: ["./src/**/*.{html,js}"],
    theme: {
        extend: {
            backgroundImage: {
                "slide1": "url('/img/banner.png')",
                
            },
            fontFamily: {
                bodoni: ['var(--font-bodoni)'],
            },
            colors: {
                lime: {
                    "100": "#F7FFD8",
                    "300": "#D1F843",
                    "500": "#9FC31D",
                },
                green: {
                    "50": "#EFFFEF",
                },
                coolGray: {
                    "900": "#111E26",
                    "950": "#010E16",
                },
            
                trueGray: {
                    "600": "#575757",
                },
                
            },
        },
        plugins: [],

    },
}