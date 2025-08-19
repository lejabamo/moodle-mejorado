# 🎓 Moodle - Arquitectura Mejorada

[![Netlify Status](https://api.netlify.com/api/v1/badges/your-badge-id/deploy-status)](https://app.netlify.com/sites/your-site-name/deploys)
[![GitHub Pages](https://img.shields.io/badge/GitHub%20Pages-Live-blue)](https://your-username.github.io/moodle-mejorado)

## 🌟 Descripción

Este proyecto presenta una versión mejorada de Moodle con una **arquitectura de información y presentación optimizada**. Diseñado para ofrecer una experiencia de usuario moderna y profesional.

## ✨ Características Destacadas

### 🎨 **Diseño Moderno**
- 🎯 Interfaz responsive con Bootstrap 5
- 🌈 Gradientes y sombras modernas
- 📝 Tipografía mejorada y legible
- 🎨 Colores consistentes y accesibles

### 🏗️ **Arquitectura de Información**
- 🧭 Navegación clara e intuitiva
- 📊 Jerarquía visual bien definida
- 📚 Secciones organizadas lógicamente
- 📱 Widgets informativos en barra lateral

### 📱 **Presentación Responsive**
- 📱 Diseño mobile-first
- 🔲 Grid system flexible
- ⚡ Componentes adaptativos
- 🧭 Navegación optimizada para móviles

## 🚀 Demo en Vivo

**🌐 [Ver Demo en Netlify](https://your-site-name.netlify.app)**

## 📁 Estructura del Proyecto

```
moodle-mejorado/
├── 📄 index.html              # Página principal mejorada
├── 📄 README.md               # Este archivo
├── 📄 .gitignore              # Archivos a ignorar en Git
├── 📁 lib/                    # Librerías (para versión PHP)
│   ├── 📄 moodlelib.php      # Funciones principales
│   ├── 📄 weblib.php         # Funciones web
│   ├── 📄 outputlib.php      # Manejo de salida
│   └── 📄 context.php        # Manejo de contextos
└── 📁 assets/                 # Recursos estáticos (opcional)
    ├── 📁 css/               # Estilos adicionales
    ├── 📁 js/                # JavaScript adicional
    └── 📁 images/            # Imágenes del proyecto
```

## 🛠️ Tecnologías Utilizadas

- **🌐 HTML5** - Estructura semántica moderna
- **🎨 CSS3** - Estilos avanzados y animaciones
- **⚡ JavaScript ES6+** - Interactividad y funcionalidad
- **🎯 Bootstrap 5** - Framework CSS responsive
- **🔤 Font Awesome** - Iconografía profesional
- **📱 CSS Grid/Flexbox** - Layout moderno y flexible

## 🚀 Cómo Usar

### **Opción 1: Ver Online (Recomendado)**
1. **Visita** la demo en vivo: [https://your-site-name.netlify.app](https://your-site-name.netlify.app)
2. **Explora** todas las funcionalidades
3. **Prueba** la responsividad en diferentes dispositivos

### **Opción 2: Descargar y Usar Localmente**
1. **Clona** este repositorio:
   ```bash
   git clone https://github.com/your-username/moodle-mejorado.git
   ```
2. **Navega** a la carpeta:
   ```bash
   cd moodle-mejorado
   ```
3. **Abre** `index.html` en tu navegador

### **Opción 3: Servidor Local**
1. **Instala** un servidor local (opcional):
   ```bash
   # Con Python 3
   python -m http.server 8000
   
   # Con Node.js
   npx serve .
   
   # Con PHP
   php -S localhost:8000
   ```
2. **Abre** en tu navegador: `http://localhost:8000`

## 🌐 Despliegue

### **Netlify (Recomendado)**
1. **Conecta** tu repositorio de GitHub a Netlify
2. **Configura** el build:
   - Build command: (dejar vacío)
   - Publish directory: `.`
3. **¡Listo!** Tu sitio estará disponible en `https://your-site-name.netlify.app`

### **GitHub Pages**
1. **Ve a** Settings → Pages en tu repositorio
2. **Selecciona** "Deploy from a branch"
3. **Elige** la rama `main`
4. **¡Listo!** Disponible en `https://your-username.github.io/moodle-mejorado`

### **Vercel**
1. **Conecta** tu repositorio a Vercel
2. **Vercel detecta** automáticamente que es un proyecto estático
3. **¡Listo!** Despliegue automático en cada push

## 🎨 Personalización

### **Colores y Estilos**
Los estilos están en el archivo `index.html` dentro de la etiqueta `<style>`. Puedes modificar:

```css
.moodle-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    /* Cambia los colores aquí */
}
```

### **Contenido**
Modifica las secciones en `index.html`:
- 📚 Cursos destacados
- 📰 Noticias
- 📊 Estadísticas
- 🔗 Enlaces de acceso rápido

### **Funcionalidades**
Agrega nuevas funciones en la sección `<script>`:
```javascript
function nuevaFuncion() {
    // Tu código aquí
}
```

## 📱 Características Responsive

- **🖥️ Desktop**: Layout completo con barra lateral
- **📱 Tablet**: Diseño adaptativo con grid flexible
- **📱 Mobile**: Navegación optimizada y contenido apilado

## 🔧 Funcionalidades Incluidas

- ✅ **Sistema de navegación** con pestañas activas
- ✅ **Modales de login y registro** funcionales
- ✅ **Tarjetas de cursos** con efectos hover
- ✅ **Widgets informativos** en barra lateral
- ✅ **Animaciones CSS** suaves y profesionales
- ✅ **Iconografía Font Awesome** integrada
- ✅ **Formularios interactivos** con validación
- ✅ **Footer completo** con enlaces sociales

## 🚀 Próximos Pasos

1. **🌐 Desplegar** en Netlify o GitHub Pages
2. **🎨 Personalizar** colores y contenido
3. **📱 Probar** en diferentes dispositivos
4. **🔗 Agregar** más páginas (cursos, usuarios, etc.)
5. **📊 Integrar** con base de datos real
6. **🔐 Implementar** autenticación real

## 🤝 Contribuir

1. **Fork** este repositorio
2. **Crea** una rama para tu feature: `git checkout -b feature/nueva-funcionalidad`
3. **Commit** tus cambios: `git commit -am 'Agregar nueva funcionalidad'`
4. **Push** a la rama: `git push origin feature/nueva-funcionalidad`
5. **Crea** un Pull Request

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

## 📞 Soporte

- **🐛 Reportar bugs**: [Issues](https://github.com/your-username/moodle-mejorado/issues)
- **💡 Sugerencias**: [Discussions](https://github.com/your-username/moodle-mejorado/discussions)
- **📧 Contacto**: tu-email@ejemplo.com

## 🙏 Agradecimientos

- **Bootstrap** por el framework CSS
- **Font Awesome** por los iconos
- **Moodle** por la inspiración
- **Comunidad** de desarrolladores

---

## 📊 Estadísticas del Repositorio

![GitHub stars](https://img.shields.io/github/stars/your-username/moodle-mejorado)
![GitHub forks](https://img.shields.io/github/forks/your-username/moodle-mejorado)
![GitHub issues](https://img.shields.io/github/issues/your-username/moodle-mejorado)
![GitHub pull requests](https://img.shields.io/github/issues-pr/your-username/moodle-mejorado)

---

**⭐ Si te gusta este proyecto, ¡dale una estrella en GitHub!**

**🔗 [Ver Demo en Vivo](https://your-site-name.netlify.app)**
