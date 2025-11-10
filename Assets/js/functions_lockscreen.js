document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("formUnlock");
  const btnUnlock = document.getElementById("btnUnlock");

  if (!form) return;

  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    btnUnlock.disabled = true;
    btnUnlock.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

    try {
      const formData = new FormData(form);
      const res = await fetch(`${base_url}/lockscreen/desbloquear`, {
        method: "POST",
        body: formData,
      });

      const data = await res.json();

      if (data.status) {
        // 🔊 Sonido suave opcional
        const audio = new Audio(`${base_url}/Assets/sounds/unlock.mp3`);
        audio.volume = 0.25;
        audio.play().catch(() => {});

        // ✨ Toast tipo “glass holograma”
        const Toast = Swal.mixin({
          toast: true,
          position: "top-end",
          showConfirmButton: false,
          timer: 3200,
          timerProgressBar: true,
          background: "rgba(255, 255, 255, 0.15)",
          color: "#fff",
          customClass: {
            popup: "animate__animated animate__fadeInUp",
          },
          didOpen: (toast) => {
            Object.assign(toast.style, {
              backdropFilter: "blur(10px)",
              WebkitBackdropFilter: "blur(10px)",
              borderRadius: "18px",
              padding: "1rem 1.4rem",
              boxShadow: "0 8px 20px rgba(0,0,0,0.3)",
              display: "flex",
              alignItems: "center",
              gap: "12px",
              border: "1px solid rgba(255,255,255,0.25)",
              backgroundImage:
                "linear-gradient(135deg, rgba(0,255,183,0.15), rgba(0,123,255,0.15))",
            });
          },
        });

        Toast.fire({
          iconHtml: `
            <div class="glow-avatar" 
                 style="
                    width:55px;height:55px;
                    border-radius:50%;
                    background: radial-gradient(circle, #00ffb7 0%, #007bff 100%);
                    padding:2px;
                    display:flex;align-items:center;justify-content:center;
                    box-shadow:0 0 10px rgba(0,255,183,0.7), 0 0 25px rgba(0,123,255,0.5);
                    animation: pulseGlow 1.5s infinite alternate;">
              <img src="${window.userImage}" 
                   style="width:49px;height:49px;border-radius:50%;object-fit:cover;">
            </div>
          `,
          title: `
            <div style="text-align:left;">
              <strong style="font-size:16px;">¡Bienvenido de nuevo, ${window.userName}!</strong><br>
              <small>Tu sesión ha sido desbloqueada con éxito.</small>
            </div>
          `,
        });

        // ⏳ Redirección suave
        setTimeout(() => {
          window.location = `${base_url}/dashboard`;
        }, 3200);

        // ✨ Animación glow (insertada al vuelo)
        const style = document.createElement("style");
        style.innerHTML = `
          @keyframes pulseGlow {
            0% { box-shadow: 0 0 8px rgba(0,255,183,0.6), 0 0 16px rgba(0,123,255,0.4); }
            100% { box-shadow: 0 0 16px rgba(0,255,183,0.9), 0 0 35px rgba(0,123,255,0.8); }
          }
        `;
        document.head.appendChild(style);

      } else {
        Swal.fire({
          icon: "error",
          title: "Contraseña incorrecta",
          text: data.msg,
          confirmButtonColor: "#007bff",
          background: "#fff",
        });
      }

    } catch (error) {
      Swal.fire({
        icon: "error",
        title: "Error de conexión",
        text: "No se pudo contactar con el servidor.",
        confirmButtonColor: "#007bff",
      });
    }

    btnUnlock.disabled = false;
    btnUnlock.innerHTML = '<i class="fas fa-arrow-right text-muted"></i>';
  });
});