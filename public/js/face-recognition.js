/**
 * Face Recognition Utilities using face-api.js
 * Handles face detection, enrollment, and verification
 */

class FaceRecognitionUtil {
    constructor() {
        this.modelsLoaded = false;
        this.stream = null;
        this.canvas = null;
        this.video = null;
    }

    /**
     * Load face-api.js models from CDN
     */
    async loadModels() {
        if (this.modelsLoaded) return true;

        try {
            const MODEL_URL = 'https://justadudewhohacks.github.io/face-api.js/models/';
            
            await Promise.all([
                faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL),
                faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
                faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL),
            ]);

            this.modelsLoaded = true;
            console.log('Face API models loaded successfully');
            return true;
        } catch (error) {
            console.error('Error loading face API models:', error);
            throw new Error('Failed to load face recognition models');
        }
    }

    /**
     * Start camera stream
     */
    async startCamera(videoElement) {
        try {
            this.video = videoElement;
            
            // Request camera access
            this.stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    width: { ideal: 640 },
                    height: { ideal: 480 },
                    facingMode: 'user'
                }
            });

            this.video.srcObject = this.stream;
            
            // Wait for video to be ready
            return new Promise((resolve) => {
                this.video.onloadedmetadata = () => {
                    this.video.play();
                    resolve(true);
                };
            });
        } catch (error) {
            console.error('Error accessing camera:', error);
            throw new Error('Camera access denied. Please allow camera access.');
        }
    }

    /**
     * Stop camera stream
     */
    stopCamera() {
        if (this.stream) {
            this.stream.getTracks().forEach(track => track.stop());
            this.stream = null;
        }
    }

    /**
     * Detect faces in image/video frame
     */
    async detectFaces(input) {
        if (!this.modelsLoaded) {
            throw new Error('Models not loaded');
        }

        try {
            const detection = await faceapi
                .detectSingleFace(input, new faceapi.TinyFaceDetectorOptions())
                .withFaceLandmarks()
                .withFaceDescriptor();

            return detection;
        } catch (error) {
            console.error('Error detecting face:', error);
            return null;
        }
    }

    /**
     * Extract face descriptor from detection
     */
    extractDescriptor(detection) {
        if (!detection || !detection.descriptor) {
            return null;
        }

        // Convert to regular array (descriptor is typed array)
        return Array.from(detection.descriptor);
    }

    /**
     * Capture current video frame as base64
     */
    captureFrame() {
        if (!this.video) {
            throw new Error('Video element not initialized');
        }

        const canvas = document.createElement('canvas');
        canvas.width = this.video.videoWidth;
        canvas.height = this.video.videoHeight;

        const ctx = canvas.getContext('2d');
        ctx.drawImage(this.video, 0, 0);

        return canvas.toDataURL('image/jpeg');
    }

    /**
     * Draw face detection box on canvas
     */
    drawDetectionBox(canvas, detection) {
        if (!detection) {
            return;
        }

        const ctx = canvas.getContext('2d');
        const box = detection.detection.box;

        // Clear canvas
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        // Draw rectangle
        ctx.strokeStyle = '#00FF00';
        ctx.lineWidth = 3;
        ctx.strokeRect(box.x, box.y, box.width, box.height);

        // Draw label
        ctx.fillStyle = '#00FF00';
        ctx.font = 'bold 16px Arial';
        ctx.fillText('Face Detected', box.x, box.y - 10);
    }

    /**
     * Real-time face detection loop
     */
    async startDetectionLoop(videoElement, canvasElement, onDetection) {
        const canvas = canvasElement;
        canvas.width = videoElement.videoWidth;
        canvas.height = videoElement.videoHeight;

        const detectFrame = async () => {
            try {
                const detection = await this.detectFaces(videoElement);
                
                if (detection) {
                    this.drawDetectionBox(canvas, detection);
                    if (onDetection) {
                        onDetection(detection);
                    }
                } else {
                    // Clear canvas if no face detected
                    const ctx = canvas.getContext('2d');
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    
                    if (onDetection) {
                        onDetection(null);
                    }
                }
            } catch (error) {
                console.error('Detection loop error:', error);
            }

            // Continue loop
            requestAnimationFrame(detectFrame);
        };

        detectFrame();
    }

    /**
     * Calculate Euclidean distance between two descriptors
     */
    calculateDistance(descriptor1, descriptor2) {
        if (descriptor1.length !== descriptor2.length || descriptor1.length !== 128) {
            throw new Error('Invalid descriptor dimensions');
        }

        let sumSquaredDiff = 0;

        for (let i = 0; i < 128; i++) {
            const diff = parseFloat(descriptor1[i]) - parseFloat(descriptor2[i]);
            sumSquaredDiff += diff * diff;
        }

        return Math.sqrt(sumSquaredDiff);
    }

    /**
     * Compare two face descriptors
     * Returns similarity score 0-100
     */
    compareDescriptors(descriptor1, descriptor2) {
        const distance = this.calculateDistance(descriptor1, descriptor2);
        const confidence = Math.max(0, (1 - distance) * 100);
        return {
            distance: distance,
            confidence: confidence,
            match: distance < 0.6 // 60% similarity threshold
        };
    }

    /**
     * Send descriptor to server for enrollment
     */
    async enrollFace(descriptor, photo) {
        try {
            const response = await fetch('/api/face-recognition/enroll', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    face_descriptor: descriptor,
                    photo: photo,
                })
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Enrollment failed');
            }

            return data;
        } catch (error) {
            console.error('Enrollment error:', error);
            throw error;
        }
    }

    /**
     * Send descriptor to server for verification
     */
    async verifyFace(descriptor, photo) {
        try {
            const response = await fetch('/api/face-recognition/verify', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    face_descriptor: descriptor,
                    photo: photo,
                })
            });

            const data = await response.json();

            if (!response.ok && response.status !== 401) {
                throw new Error(data.message || 'Verification failed');
            }

            return data;
        } catch (error) {
            console.error('Verification error:', error);
            throw error;
        }
    }

    /**
     * Get face enrollment status
     */
    async getStatus() {
        try {
            const response = await fetch('/api/face-recognition/status', {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            });

            return await response.json();
        } catch (error) {
            console.error('Status error:', error);
            throw error;
        }
    }

    /**
     * Accept privacy consent
     */
    async acceptConsent() {
        try {
            const response = await fetch('/api/face-recognition/accept-consent', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            });

            return await response.json();
        } catch (error) {
            console.error('Consent error:', error);
            throw error;
        }
    }

    /**
     * Delete face data
     */
    async deleteFaceData() {
        try {
            const response = await fetch('/api/face-recognition/delete', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            });

            return await response.json();
        } catch (error) {
            console.error('Delete error:', error);
            throw error;
        }
    }
}

// Export for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = FaceRecognitionUtil;
}
