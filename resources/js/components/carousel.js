export default function carousel({ slides = [] }) {
  return {
    slides,
    current: 0,
    interval: null,
    duration: 7000,

    init() {
      this.startRotation();
    },
    startRotation() {
      this.stopRotation();
      this.interval = setInterval(() => this.next(), this.duration);
    },
    stopRotation() {
      if (this.interval) {
        clearInterval(this.interval);
        this.interval = null;
      }
    },
    next() {
      this.current = (this.current + 1) % this.slides.length;
    },
    prev() {
      this.current = (this.current - 1 + this.slides.length) % this.slides.length;
    },
    goTo(i) {
      this.current = i;
    }
  }
}
