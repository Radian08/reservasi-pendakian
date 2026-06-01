<script>
        const toggleSidebar = document.querySelector(".toggle-sidebar")

        toggleSidebar.addEventListener("click", function(){
            const sidebar = document.querySelector(".sidebar")
            const content = document.querySelector(".content")

            sidebar.classList.toggle("collapsed")
            content.classList.toggle("extended")
        })

        const toggleMenu = document.querySelectorAll(".toggle-menu")

        toggleMenu.forEach(el => {
            el.addEventListener("click", function(e){
                e.preventDefault()
                const dropdown = this.closest(".dropdown")
                dropdown.classList.toggle("open")
            })
        })
    </script>
</body>
</html>