-- ========================================
-- PREDICTIVE DELIVERY SYSTEM
-- Traffic-Aware Delivery Prediction with Google Maps API
-- ========================================

USE [UJI_DB]
GO

PRINT '========================================';
PRINT 'Creating Predictive Delivery System...';
PRINT '========================================';

-- ========================================
-- TABLE: predictive_analytics
-- ========================================
IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'predictive_analytics') AND type = 'U')
BEGIN
    CREATE TABLE predictive_analytics (
        id_prediction INT IDENTITY(1,1) PRIMARY KEY,
        prediction_date DATETIME NOT NULL DEFAULT GETDATE(),
        delivery_date DATE NOT NULL,
        id_customer INT NOT NULL,
        nama_customer NVARCHAR(100),
        alamat_customer NVARCHAR(MAX),
        zona VARCHAR(20),
        
        -- Route & Distance
        route_distance_km DECIMAL(10,2),
        estimated_duration_minutes INT,
        
        -- Traffic Analysis (from Google Maps API)
        traffic_condition VARCHAR(20), -- 'GREEN', 'YELLOW', 'RED'
        traffic_delay_minutes INT DEFAULT 0,
        traffic_light_count INT DEFAULT 0,
        traffic_light_delay_minutes INT DEFAULT 0,
        
        -- Risk Scoring
        risk_score DECIMAL(5,2), -- 0.00 to 1.00
        risk_level VARCHAR(20), -- 'LOW', 'MEDIUM', 'HIGH', 'CRITICAL'
        delay_probability_percent INT,
        
        -- Prediction Results
        predicted_arrival_time TIME,
        recommended_departure_time TIME,
        alternative_route_available BIT DEFAULT 0,
        alternative_route_info NVARCHAR(MAX),
        
        -- Actual vs Prediction (untuk learning)
        actual_arrival_time TIME NULL,
        actual_delay_minutes INT NULL,
        prediction_accuracy DECIMAL(5,2) NULL,
        
        -- Metadata
        created_by VARCHAR(50) DEFAULT 'SYSTEM',
        created_date DATETIME DEFAULT GETDATE(),
        
        CONSTRAINT FK_predictive_customer FOREIGN KEY (id_customer) 
            REFERENCES master_customer(id_customer)
    );
    
    CREATE INDEX IX_predictive_date ON predictive_analytics(delivery_date);
    CREATE INDEX IX_predictive_customer ON predictive_analytics(id_customer);
    CREATE INDEX IX_predictive_risk ON predictive_analytics(risk_level);
    
    PRINT '✓ Table predictive_analytics created';
END
ELSE
    PRINT '✓ Table predictive_analytics already exists';

-- ========================================
-- STORED PROCEDURE: sp_predict_delivery_schedule
-- ========================================
IF EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'sp_predict_delivery_schedule') AND type = 'P')
    DROP PROCEDURE sp_predict_delivery_schedule;
GO

CREATE PROCEDURE sp_predict_delivery_schedule
    @delivery_date DATE,
    @zona VARCHAR(20) = NULL,
    @id_customer INT = NULL,
    @departure_time TIME = '08:00'
AS
BEGIN
    SET NOCOUNT ON;
    
    DECLARE @current_time TIME = @departure_time;
    DECLARE @route_sequence INT = 1;
    
    -- Temporary table untuk hasil prediksi
    CREATE TABLE #PredictionResults (
        route_sequence INT,
        id_customer INT,
        nama_customer NVARCHAR(100),
        alamat_customer NVARCHAR(MAX),
        zona VARCHAR(20),
        route_distance_km DECIMAL(10,2),
        traffic_condition VARCHAR(20),
        traffic_delay_minutes INT,
        traffic_light_count INT,
        traffic_light_delay_minutes INT,
        estimated_duration_minutes INT,
        risk_score DECIMAL(5,2),
        risk_level VARCHAR(20),
        delay_probability_percent INT,
        predicted_arrival_time TIME,
        recommended_departure_time TIME,
        alternative_route_available BIT,
        notes NVARCHAR(MAX)
    );
    
    -- Get customers untuk prediksi
    DECLARE @CustomerList TABLE (
        id_customer INT,
        nama_customer NVARCHAR(100),
        alamat NVARCHAR(MAX),
        zona VARCHAR(20),
        lat DECIMAL(10,7),
        lon DECIMAL(10,7),
        avg_monthly_volume DECIMAL(18,2)
    );
    
    INSERT INTO @CustomerList
    SELECT 
        c.id_customer,
        c.nama_customer,
        c.alamat,
        c.zona,
        0 AS lat,  -- Placeholder untuk future GPS integration
        0 AS lon,  -- Placeholder untuk future GPS integration
        ISNULL(l.delivered_volume, c.min_contract_vol) AS avg_monthly_volume
    FROM master_customer c
    LEFT JOIN log_volume_bulanan l ON c.id_customer = l.id_customer
        AND l.periode_bulan = YEAR(GETDATE()) * 100 + MONTH(GETDATE())
    WHERE c.is_active = 1
        AND c.payment_terms = 'POSTPAID'
        AND (@zona IS NULL OR c.zona = @zona)
        AND (@id_customer IS NULL OR c.id_customer = @id_customer)
    ORDER BY 
        c.zona,
        CASE 
            WHEN c.token_aging = 'LUNAS' THEN 1
            WHEN c.token_aging = 'TUNGGAK1' THEN 2
            ELSE 3
        END,
        c.nama_customer;
    
    -- Loop through customers dan calculate predictions
    DECLARE @cust_id INT, @cust_name NVARCHAR(100), @cust_address NVARCHAR(MAX), 
            @cust_zona VARCHAR(20), @cust_lat DECIMAL(10,7), @cust_lon DECIMAL(10,7);
    
    DECLARE customer_cursor CURSOR FOR
    SELECT id_customer, nama_customer, alamat, zona, lat, lon
    FROM @CustomerList;
    
    OPEN customer_cursor;
    FETCH NEXT FROM customer_cursor INTO @cust_id, @cust_name, @cust_address, @cust_zona, @cust_lat, @cust_lon;
    
    WHILE @@FETCH_STATUS = 0
    BEGIN
        -- Simulate traffic analysis (akan diganti dengan Google Maps API call dari PHP)
        DECLARE @distance_km DECIMAL(10,2);
        DECLARE @traffic_condition VARCHAR(20);
        DECLARE @traffic_delay INT;
        DECLARE @traffic_light_count INT;
        DECLARE @traffic_light_delay INT;
        DECLARE @base_duration INT;
        DECLARE @total_duration INT;
        DECLARE @risk_score DECIMAL(5,2);
        DECLARE @risk_level VARCHAR(20);
        DECLARE @delay_prob INT;
        
        -- Calculate distance (dummy formula berdasarkan zona)
        SET @distance_km = CASE 
            WHEN @cust_zona = 'ZONA A' THEN 15.0 + (ABS(CHECKSUM(NEWID())) % 10)
            WHEN @cust_zona = 'ZONA B' THEN 25.0 + (ABS(CHECKSUM(NEWID())) % 15)
            ELSE 35.0 + (ABS(CHECKSUM(NEWID())) % 20)
        END;
        
        -- Traffic analysis berdasarkan waktu
        DECLARE @hour INT = DATEPART(HOUR, @current_time);
        
        -- Rush hour detection (7-9 AM, 5-7 PM)
        IF (@hour BETWEEN 7 AND 9) OR (@hour BETWEEN 17 AND 19)
        BEGIN
            SET @traffic_condition = 'RED';
            SET @traffic_delay = 15 + (ABS(CHECKSUM(NEWID())) % 20); -- 15-35 menit
        END
        ELSE IF (@hour BETWEEN 10 AND 16)
        BEGIN
            SET @traffic_condition = 'GREEN';
            SET @traffic_delay = 0 + (ABS(CHECKSUM(NEWID())) % 5); -- 0-5 menit
        END
        ELSE
        BEGIN
            SET @traffic_condition = 'YELLOW';
            SET @traffic_delay = 5 + (ABS(CHECKSUM(NEWID())) % 10); -- 5-15 menit
        END;
        
        -- Traffic light estimation (1 per 2km di urban area)
        SET @traffic_light_count = CAST(@distance_km / 2 AS INT);
        SET @traffic_light_delay = @traffic_light_count * 2; -- 2 menit per lampu
        
        -- Base duration (asumsi 30 km/jam di kota)
        SET @base_duration = CAST((@distance_km / 30.0) * 60 AS INT);
        
        -- Total duration
        SET @total_duration = @base_duration + @traffic_delay + @traffic_light_delay;
        
        -- Risk Score Calculation
        -- Formula: (Traffic × 0.4) + (Traffic Lights × 0.3) + (Distance × 0.2) + (Time × 0.1)
        DECLARE @traffic_score DECIMAL(5,2) = CASE @traffic_condition
            WHEN 'RED' THEN 0.8
            WHEN 'YELLOW' THEN 0.5
            ELSE 0.2
        END;
        
        DECLARE @light_score DECIMAL(5,2) = CASE 
            WHEN @traffic_light_count > 10 THEN 0.9
            WHEN @traffic_light_count > 5 THEN 0.6
            ELSE 0.3
        END;
        
        DECLARE @distance_score DECIMAL(5,2) = CASE 
            WHEN @distance_km > 40 THEN 0.8
            WHEN @distance_km > 25 THEN 0.5
            ELSE 0.3
        END;
        
        DECLARE @time_score DECIMAL(5,2) = CASE 
            WHEN @hour BETWEEN 7 AND 9 THEN 0.9
            WHEN @hour BETWEEN 17 AND 19 THEN 0.85
            ELSE 0.4
        END;
        
        SET @risk_score = (@traffic_score * 0.4) + 
                         (@light_score * 0.3) + 
                         (@distance_score * 0.2) + 
                         (@time_score * 0.1);
        
        -- Risk Level & Delay Probability
        IF @risk_score >= 0.7
        BEGIN
            SET @risk_level = 'HIGH';
            SET @delay_prob = 40 + (ABS(CHECKSUM(NEWID())) % 30); -- 40-70%
        END
        ELSE IF @risk_score >= 0.5
        BEGIN
            SET @risk_level = 'MEDIUM';
            SET @delay_prob = 20 + (ABS(CHECKSUM(NEWID())) % 20); -- 20-40%
        END
        ELSE
        BEGIN
            SET @risk_level = 'LOW';
            SET @delay_prob = 5 + (ABS(CHECKSUM(NEWID())) % 15); -- 5-20%
        END;
        
        -- Calculate predicted arrival time
        DECLARE @predicted_arrival TIME = DATEADD(MINUTE, @total_duration, @current_time);
        
        -- Insert prediction result
        INSERT INTO #PredictionResults
        VALUES (
            @route_sequence,
            @cust_id,
            @cust_name,
            @cust_address,
            @cust_zona,
            @distance_km,
            @traffic_condition,
            @traffic_delay,
            @traffic_light_count,
            @traffic_light_delay,
            @total_duration,
            @risk_score,
            @risk_level,
            @delay_prob,
            @predicted_arrival,
            @current_time, -- departure time for this customer
            CASE WHEN @risk_score >= 0.7 THEN 1 ELSE 0 END,
            CASE 
                WHEN @risk_score >= 0.7 THEN 'Consider alternative route or reschedule to non-rush hour'
                WHEN @risk_score >= 0.5 THEN 'Monitor traffic conditions closely'
                ELSE 'Normal delivery conditions expected'
            END
        );
        
        -- Update current time untuk customer berikutnya (tambah duration + 30 menit loading/unloading)
        SET @current_time = DATEADD(MINUTE, @total_duration + 30, @current_time);
        SET @route_sequence = @route_sequence + 1;
        
        FETCH NEXT FROM customer_cursor INTO @cust_id, @cust_name, @cust_address, @cust_zona, @cust_lat, @cust_lon;
    END;
    
    CLOSE customer_cursor;
    DEALLOCATE customer_cursor;
    
    -- Save predictions to permanent table
    INSERT INTO predictive_analytics (
        delivery_date, id_customer, nama_customer, alamat_customer, zona,
        route_distance_km, estimated_duration_minutes,
        traffic_condition, traffic_delay_minutes, 
        traffic_light_count, traffic_light_delay_minutes,
        risk_score, risk_level, delay_probability_percent,
        predicted_arrival_time, recommended_departure_time,
        alternative_route_available, alternative_route_info
    )
    SELECT 
        @delivery_date,
        id_customer, nama_customer, alamat_customer, zona,
        route_distance_km, estimated_duration_minutes,
        traffic_condition, traffic_delay_minutes,
        traffic_light_count, traffic_light_delay_minutes,
        risk_score, risk_level, delay_probability_percent,
        predicted_arrival_time, recommended_departure_time,
        alternative_route_available, notes
    FROM #PredictionResults;
    
    -- Return hasil prediksi
    SELECT 
        route_sequence,
        id_customer,
        nama_customer,
        alamat_customer,
        zona,
        route_distance_km,
        traffic_condition,
        traffic_delay_minutes,
        traffic_light_count,
        traffic_light_delay_minutes,
        estimated_duration_minutes,
        risk_score,
        risk_level,
        delay_probability_percent,
        predicted_arrival_time,
        recommended_departure_time,
        alternative_route_available,
        notes,
        -- Traffic condition icon for display
        CASE traffic_condition
            WHEN 'GREEN' THEN '🟢'
            WHEN 'YELLOW' THEN '🟡'
            WHEN 'RED' THEN '🔴'
        END AS traffic_icon,
        -- Risk badge
        CASE risk_level
            WHEN 'LOW' THEN 'success'
            WHEN 'MEDIUM' THEN 'warning'
            WHEN 'HIGH' THEN 'danger'
        END AS risk_badge
    FROM #PredictionResults
    ORDER BY route_sequence;
    
    DROP TABLE #PredictionResults;
END;
GO

PRINT '✓ Stored Procedure sp_predict_delivery_schedule created';

-- ========================================
-- TEST EXECUTION
-- ========================================
PRINT '========================================';
PRINT 'Testing Predictive Delivery System...';
PRINT '========================================';

-- Test untuk besok dengan zona default
DECLARE @tomorrow DATE = DATEADD(DAY, 1, CAST(GETDATE() AS DATE));

EXEC sp_predict_delivery_schedule 
    @delivery_date = @tomorrow,
    @zona = NULL,
    @id_customer = NULL,
    @departure_time = '08:00';

PRINT '========================================';
PRINT 'Predictive Delivery System CREATED!';
PRINT 'Next: Integrate with Google Maps API in PHP';
PRINT '========================================';
