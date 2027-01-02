            const donate = document.getElementById('donateButton')

            if (donate) {
                const odkazy = [
                    'https://www.clovekvtisni.cz/',
                    'https://www.dobryandel.cz/',
                    'https://pesvnouzi.cz/'
                ]

                donate.addEventListener('click', () => {
                    const cislo = Math.floor(Math.random() * 3)   // 0, 1 nebo 2
                    window.location.href = odkazy[cislo]
                })
            }