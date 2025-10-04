const show = document.querySelectorAll(".faqs");

		show.forEach((faqs) => {
		faqs.addEventListener("click", () => {
			if(faqs.classList.contains("active"))
			{
				faqs.classList.remove("active")
			}
				
			else
			{
				faqs.classList.add("active")
			}
		});
	})